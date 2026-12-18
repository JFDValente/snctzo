<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aluno;
use App\Models\Atividade;
use App\Models\Professor;
use App\Services\Certificados\GeradorCertificado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\HeaderUtils;

class CertificadoController extends Controller
{
    public function projetos(Request $request)
    {
        $busca = trim((string) $request->query('busca', ''));
        $registros = Atividade::query()->withCount([
            'alunos as alunos_regulares' => fn ($q) => $q->where('atividade_aluno.cadastrado_tardiamente', false),
            'professores as professores_regulares' => fn ($q) => $q->where('atividade_professor.cadastrado_tardiamente', false),
        ])->when($busca !== '', fn ($q) => $q->where('nome', 'like', '%'.$busca.'%'))
            ->orderBy('nome')->orderBy('id')->paginate(20)->withQueryString();

        return view('admin.certificados.index', ['registros' => $registros, 'busca' => $busca, 'tipo' => 'projetos']);
    }

    public function pessoas(Request $request)
    {
        $busca = trim((string) $request->query('busca', ''));
        $alunos = DB::table('alunos')->select('id', 'nome')->selectRaw("'aluno' as tipo");
        $professores = DB::table('professores')->select('id', 'nome')->selectRaw("'professor' as tipo");
        $registros = DB::query()->fromSub($alunos->unionAll($professores), 'pessoas')
            ->when($busca !== '', fn ($q) => $q->where('nome', 'like', '%'.$busca.'%'))
            ->orderBy('nome')->orderBy('tipo')->orderBy('id')->paginate(20)->withQueryString();
        foreach ($registros as $pessoa) {
            $pessoa->elegivel = $this->atividadesComPresenca($pessoa->tipo, $pessoa->id)->exists();
        }

        return view('admin.certificados.index', ['registros' => $registros, 'busca' => $busca, 'tipo' => 'pessoas']);
    }

    public function apresentacao(Atividade $atividade, GeradorCertificado $gerador)
    {
        $atividade->load(['alunos', 'professores', 'professorResponsavel']);
        $alunos = $atividade->alunos->filter(fn ($p) => ! $p->pivot->cadastrado_tardiamente);
        $professores = $atividade->professores->filter(fn ($p) => ! $p->pivot->cadastrado_tardiamente);
        if ($alunos->isEmpty() && $professores->isEmpty()) {
            return back()->withErrors(['certificado' => 'Esta atividade não possui participantes elegíveis para o certificado.']);
        }
        $nomes = $alunos->pluck('nome')->concat($professores->where('id', '!=', $atividade->professor_responsavel_id)->pluck('nome'))->sort(SORT_NATURAL | SORT_FLAG_CASE)->values();
        $coordenador = $atividade->professorResponsavel->nome;
        $autoria = $nomes->isEmpty() ? "sob coordenação de {$coordenador}" : 'de autoria de '.$nomes->implode(', ')." e coordenação de {$coordenador}";
        $texto = "Certificamos que o trabalho “{$atividade->nome}”, {$autoria}, foi apresentado durante a 22ª Semana Nacional de Ciência e Tecnologia na Zona Oeste — SNCTZO, realizada nos dias 20 e 21 de outubro de 2026, no Centro Esportivo Miécimo da Silva.";

        $palavras = preg_split('/\s+/u', trim($atividade->nome), -1, PREG_SPLIT_NO_EMPTY);
        $nomeArquivo = 'cert-apresentacao-'.$this->nomeSeguro(implode(' ', array_slice($palavras, 0, 4))).'.pdf';

        return $this->baixar($gerador, [$texto], $nomeArquivo);
    }

    public function expositor(string $tipo, int $id, GeradorCertificado $gerador)
    {
        $pessoa = ($tipo === 'aluno' ? Aluno::class : Professor::class)::findOrFail($id);
        $atividades = $this->atividadesComPresenca($tipo, $id)->get();
        if ($atividades->isEmpty()) {
            return back()->withErrors(['certificado' => 'Esta pessoa não possui certificado de expositor disponível.']);
        }
        $textos = $atividades->map(fn ($a) => "participou como expositor(a) da atividade “{$a->nome}”, apresentada durante a 22ª Semana Nacional de Ciência e Tecnologia na Zona Oeste — SNCTZO, realizada nos dias 20 e 21 de outubro de 2026, no Centro Esportivo Miécimo da Silva (Campo Grande, Rio de Janeiro/RJ), perfazendo a carga horária de ".($a->turnos * 5).' horas.')->all();

        $nomeArquivo = 'cert-expositor-'.$this->nomeSeguro($pessoa->nome).'.pdf';

        return $this->baixar($gerador, $textos, $nomeArquivo, $pessoa->nome);
    }

    private function atividadesComPresenca(string $tipo, int $id)
    {
        $vinculo = $tipo === 'aluno' ? 'atividade_aluno' : 'atividade_professor';
        $presencas = $tipo === 'aluno' ? 'presencas_alunos' : 'presencas_professores';
        $coluna = $tipo === 'aluno' ? 'aluno_id' : 'professor_id';

        return DB::table('atividades as a')->join($vinculo.' as v', 'v.atividade_id', '=', 'a.id')
            ->join('periodos_de_presenca as periodo', 'periodo.atividade_id', '=', 'a.id')
            ->join($presencas.' as p', function ($join) use ($coluna) {
                $join->on('p.periodo_de_presenca_id', '=', 'periodo.id')->on('p.'.$coluna, '=', 'v.'.$coluna);
            })->where('v.'.$coluna, $id)->where('v.cadastrado_tardiamente', false)
            ->where('p.status', 'presente')->whereNotNull('periodo.confirmado_em')->whereNull('a.deleted_at')
            ->select('a.id', 'a.nome')->selectRaw('COUNT(*) as turnos')->groupBy('a.id', 'a.nome')->orderBy('a.nome')->orderBy('a.id');
    }

    private function baixar(GeradorCertificado $gerador, array $textos, string $nome, ?string $nomeExpositor = null)
    {
        try {
            $pdf = $gerador->gerar($textos, $nomeExpositor);
        } catch (ValidationException $erro) {
            return back()->withErrors($erro->errors());
        }

        $alternativo = preg_replace('/[^A-Za-z0-9. -]/', '-', Str::ascii($nome));

        return response($pdf, 200, ['Content-Type' => 'application/pdf', 'Content-Disposition' => HeaderUtils::makeDisposition('attachment', $nome, $alternativo), 'Cache-Control' => 'private, no-store']);
    }

    private function nomeSeguro(string $nome): string
    {
        $nome = preg_replace('/[\x00-\x1f\x7f\/\\\\<>:"|?*%]+/u', '-', $nome);
        $nome = trim(preg_replace('/\s+/u', ' ', $nome), ' .-');

        return $nome === '' ? 'sem-nome' : $nome;
    }
}
