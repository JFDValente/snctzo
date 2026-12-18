<?php

namespace App\Services\Certificados;

use Dompdf\Dompdf;
use Illuminate\Validation\ValidationException;

class GeradorCertificado
{
    public function gerar(array $textos): string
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

        foreach ($textos as $indice => $texto) {
            if ($indice > 0) {
                $canvas->new_page();
            }
            $canvas->image(resource_path('certificados/fundo-certificado.jpeg'), 0, 0, $largura, $altura);
            $linhas = [];
            $tamanho = 0;
            $larguraTexto = 0;
            foreach ([480, 720] as $larguraDisponivel) {
                for ($tam = 18; $tam >= 9; $tam--) {
                    $resultado = [];
                    $linha = '';
                    foreach (preg_split('/\s+/u', trim($texto)) as $palavra) {
                        $candidata = $linha === '' ? $palavra : $linha.' '.$palavra;
                        if ($metricas->getTextWidth($palavra, $fonte, $tam) > $larguraDisponivel) {
                            continue 2;
                        }
                        if ($metricas->getTextWidth($candidata, $fonte, $tam) > $larguraDisponivel) {
                            $resultado[] = $linha;
                            $linha = $palavra;
                        } else {
                            $linha = $candidata;
                        }
                    }
                    if ($linha !== '') {
                        $resultado[] = $linha;
                    }
                    if (count($resultado) * $tam * 1.3 <= 250) {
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
            $y = 185 + (250 - count($linhas) * $tamanho * 1.3) / 2;
            foreach ($linhas as $linha) {
                $x = 35 + ($larguraTexto - $metricas->getTextWidth($linha, $fonte, $tamanho)) / 2;
                $canvas->text($x, $y, $linha, $fonte, $tamanho, [0.08, 0.12, 0.22]);
                $y += $tamanho * 1.3;
            }
        }

        return $pdf->output();
    }
}
