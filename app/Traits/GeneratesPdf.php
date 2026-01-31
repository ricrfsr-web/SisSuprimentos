<?php

namespace App\Traits;

use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Trait para gerar PDFs
 * Centraliza lógica de PDF em um único lugar
 */
trait GeneratesPdf
{
    /**
     * Gera PDF genérico
     */
    protected function generatePdf(string $view, array $data, string $filename, string $paperSize = 'A4', string $orientation = 'portrait')
    {
        $pdf = Pdf::loadView($view, $data);
        $pdf->setPaper($paperSize, $orientation);

        return $pdf->download($filename);
    }

    /**
     * Gera PDF de DOD
     */
    public function generateDodPdf($dod)
    {
        return $this->generatePdf(
            'pdf.dod',
            ['dod' => $dod->load(['items', 'suprimento', 'user'])],
            "DOD-{$dod->id}.pdf",
            'A4',
            'portrait'
        );
    }

    /**
     * Gera PDF de Análise de Preços
     */
    public function generateAnalisePrecosPdf($dod)
    {
        return $this->generatePdf(
            'pdf.analise-precos',
            ['dod' => $dod->load(['items.pesquisas'])],
            "Analise-Precos-DOD-{$dod->id}.pdf",
            'A4',
            'landscape'
        );
    }

    /**
     * Gera PDF de Prestação de Contas
     */
    public function generatePrestacaoPdf($prestacao)
    {
        return $this->generatePdf(
            'pdf.prestacao-contas',
            ['prestacao' => $prestacao->load(['suprimento', 'dod', 'compras'])],
            "Prestacao-{$prestacao->id}.pdf",
            'A4',
            'portrait'
        );
    }

    /**
     * Stream PDF ao invés de download
     */
    protected function streamPdf(string $view, array $data, string $paperSize = 'A4', string $orientation = 'portrait')
    {
        $pdf = Pdf::loadView($view, $data);
        $pdf->setPaper($paperSize, $orientation);

        return $pdf->stream();
    }
}
