<?php

namespace Tests\Feature;

use App\Models\Aluno;
use App\Models\Atividade;
use App\Models\Curso;
use App\Models\Instituicao;
use App\Models\Professor;
use App\Models\User;
use App\Services\Certificados\GeradorCertificado;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class CertificadosTest extends TestCase
{
    use RefreshDatabase;

    public function test_acesso_restrito_e_listagens_funcionam(): void
    {
        $this->get(route('admin.certificados.projetos'))->assertRedirect();
        $operador = User::factory()->create(['perfil' => User::PERFIL_OPERADOR_PRESENCA]);
        $this->actingAs($operador)->get(route('admin.certificados.pessoas'))->assertForbidden();
        $admin = User::factory()->create();
        $this->actingAs($admin)->get(route('admin.certificados.projetos'))->assertOk();
        $this->actingAs($admin)->get(route('admin.certificados.pessoas'))->assertOk();
    }

    public function test_emissao_considera_presenca_vinculo_e_exclusao(): void
    {
        $admin = User::factory()->create();
        $instituicao = Instituicao::create(['nome' => 'Unidade']);
        $curso = Curso::create(['instituicao_id' => $instituicao->id, 'nome' => 'Curso']);
        $professor = Professor::create(['nome' => 'Coordenador', 'instituicao_id' => $instituicao->id, 'email' => 'c@example.test']);
        $atividade = Atividade::create(['token_submissao' => (string) Str::uuid(), 'curso_id' => $curso->id, 'professor_responsavel_id' => $professor->id, 'nome' => 'Projeto de ciência e tecnologia', 'participa_dia_20' => true, 'participa_dia_21' => false, 'resumo' => 'Resumo', 'termos_aceitos_em' => now(), 'versao_termos' => '2026.1']);
        $aluno = Aluno::create(['nome' => 'José de Teste']);
        $atividade->alunos()->attach($aluno->id, ['cadastrado_tardiamente' => false]);
        $periodo = DB::table('periodos_de_presenca')->insertGetId(['atividade_id' => $atividade->id, 'data' => '2026-10-20', 'turno' => 'manha', 'confirmado_por_id' => $admin->id, 'confirmado_em' => now()]);
        DB::table('presencas_alunos')->insert(['periodo_de_presenca_id' => $periodo, 'aluno_id' => $aluno->id, 'status' => 'presente']);

        $this->actingAs($admin)->get(route('admin.certificados.projetos'))->assertOk()->assertSee('Baixar apresentação');
        $this->get(route('admin.certificados.pessoas'))->assertOk()->assertSee('Baixar expositor');
        $pdf = $this->get(route('admin.certificados.expositor', ['aluno', $aluno->id]))->assertOk();
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
        $this->assertStringContainsString("filename*=utf-8''cert-expositor-Jos%C3%A9%20de%20Teste.pdf", $pdf->headers->get('content-disposition'));
        $apresentacao = $this->get(route('admin.certificados.apresentacao', $atividade))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString("filename*=utf-8''cert-apresentacao-Projeto%20de%20ci%C3%AAncia%20e.pdf", $apresentacao->headers->get('content-disposition'));
        $this->mock(GeradorCertificado::class)->shouldReceive('gerar')->once()->withArgs(function ($textos, $nome) {
            return count($textos) === 1 && str_contains($textos[0], '5 horas') && $nome === 'José de Teste';
        })->andReturn('%PDF-teste');
        $this->get(route('admin.certificados.expositor', ['aluno', $aluno->id]))->assertOk();
        $atividade->alunos()->updateExistingPivot($aluno->id, ['cadastrado_tardiamente' => true]);
        $this->get(route('admin.certificados.apresentacao', $atividade))->assertSessionHasErrors('certificado');
        $this->get(route('admin.certificados.expositor', ['aluno', $aluno->id]))->assertSessionHasErrors('certificado');
        $atividade->delete();
        $this->get(route('admin.certificados.apresentacao', $atividade->id))->assertNotFound();
    }
}
