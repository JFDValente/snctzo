<?php

namespace App\Services\Certificados;

use Dompdf\Dompdf;
use Illuminate\Validation\ValidationException;

class GeradorCertificado
{
    public function gerar(array $textos, ?string $nomeExpositor = null): string
    {
        $pdf = new Dompdf;
        $largura = 842;
        $altura = $largura * 1054 / 1492;
        $pdf->setPaper([0, 0, $largura, $altura]);
        $pdf->loadHtml('<html><body></body></html>');
        $pdf->render();
        $canvas = $pdf->getCanvas();
        $metricas = $pdf->getFontMetrics();
        $fonte = $metricas->getFont('Helvetica');
        $fonteNome = $metricas->getFont('Helvetica', 'bold');
        $roxo = [0.309825, 0.109786, 0.560778];
        $azul = [0, 0.592185, 0.698037];

        foreach ($textos as $indice => $texto) {
            if ($indice > 0) {
                $canvas->new_page();
            }
            $canvas->image(resource_path('certificados/fundo-certificado.jpeg'), 0, 0, $largura, $altura);
            $inicioCorpo = 185;
            $alturaCorpo = 250;
            if ($nomeExpositor !== null) {
                $titulo = 'Certificamos que';
                $canvas->text(35 + (510 - $metricas->getTextWidth($titulo, $fonte, 17)) / 2, 180, $titulo, $fonte, 17, $roxo);
                $nomeLinhas = [];
                $nomeTamanho = 0;
                for ($tamNome = 21; $tamNome >= 9; $tamNome--) {
                    $nomeLinhas = $this->quebrarTexto($nomeExpositor, $metricas, $fonteNome, $tamNome, 510);
                    if ($nomeLinhas !== null && count($nomeLinhas) * $tamNome * 1.2 <= 50) {
                        $nomeTamanho = $tamNome;
                        break;
                    }
                }
                if ($nomeTamanho === 0) {
                    throw ValidationException::withMessages(['certificado' => 'Não foi possível acomodar o nome do expositor de forma legível no certificado.']);
                }
                $yNome = 225 + (50 - count($nomeLinhas) * $nomeTamanho * 1.2) / 2;
                foreach ($nomeLinhas as $linhaNome) {
                    $xNome = 35 + (510 - $metricas->getTextWidth($linhaNome, $fonteNome, $nomeTamanho)) / 2;
                    $canvas->text($xNome, $yNome, $linhaNome, $fonteNome, $nomeTamanho, $azul);
                    $yNome += $nomeTamanho * 1.2;
                }
                $inicioCorpo = 285;
                $alturaCorpo = 150;
            }
            $linhas = [];
            $tamanho = 0;
            $larguraTexto = 0;
            foreach ([$nomeExpositor !== null ? 510 : 480, 720] as $larguraDisponivel) {
                for ($tam = 18; $tam >= 9; $tam--) {
                    $resultado = $this->quebrarTexto($texto, $metricas, $fonte, $tam, $larguraDisponivel);
                    if ($resultado !== null && count($resultado) * $tam * 1.3 <= $alturaCorpo) {
                        $linhas = $resultado;
                        $tamanho = $tam;
                        $larguraTexto = $larguraDisponivel;
                        break 2;
                    }
                }
            }
            if ($tamanho === 0) {
                throw ValidationException::withMessages(['certificado' => 'Não foi possível acomodar todo o texto de forma legível no certificado.']);
            }
            $y = $nomeExpositor !== null ? $inicioCorpo : $inicioCorpo + ($alturaCorpo - count($linhas) * $tamanho * 1.3) / 2;
            foreach ($linhas as $indiceLinha => $linha) {
                $x = $nomeExpositor !== null ? 35 : 35 + ($larguraTexto - $metricas->getTextWidth($linha, $fonte, $tamanho)) / 2;
                $espacos = substr_count($linha, ' ');
                $espacamento = $nomeExpositor !== null && $indiceLinha < count($linhas) - 1 && $espacos > 0
                    ? ($larguraTexto - $metricas->getTextWidth($linha, $fonte, $tamanho)) / $espacos : 0;
                $canvas->text($x, $y, $linha, $fonte, $tamanho, $roxo, $espacamento);
                $y += $tamanho * 1.3;
            }
        }

        return $pdf->output();
    }

    private function quebrarTexto(string $texto, $metricas, string $fonte, int $tamanho, int $largura): ?array
    {
        $linhas = [];
        $linha = '';
        foreach (preg_split('/\s+/u', trim($texto)) as $palavra) {
            if ($metricas->getTextWidth($palavra, $fonte, $tamanho) > $largura) {
                return null;
            }
            $candidata = $linha === '' ? $palavra : $linha.' '.$palavra;
            if ($metricas->getTextWidth($candidata, $fonte, $tamanho) > $largura) {
                $linhas[] = $linha;
                $linha = $palavra;
            } else {
                $linha = $candidata;
            }
        }
        if ($linha !== '') {
            $linhas[] = $linha;
        }

        return $linhas;
    }
}
