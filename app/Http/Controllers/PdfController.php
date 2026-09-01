<?php

namespace App\Http\Controllers;

use App\Models\OrdenTrabajo;
use App\Models\Despacho;
use App\Models\Certificado;
use App\Models\Etiqueta;
use Mpdf\Mpdf;

class PdfController extends Controller
{
    /** Crea una instancia de mPDF en tamaño A4 con márgenes cómodos. */
    private function mpdf(array $config = []): Mpdf
    {
        return new Mpdf(array_merge([
            'mode'          => 'utf-8',
            'format'        => 'A4',
            'default_font'  => 'dejavusans',
            'margin_top'    => 12,
            'margin_bottom' => 12,
            'margin_left'   => 12,
            'margin_right'  => 12,
        ], $config));
    }

    /** Envía el PDF al navegador para verlo/imprimirlo. */
    private function salida(Mpdf $mpdf, string $nombre)
    {
        return response($mpdf->Output($nombre, \Mpdf\Output\Destination::STRING_RETURN))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $nombre . '"');
    }

    public function orden(OrdenTrabajo $orden)
    {
        $orden->load('despachos', 'certificados', 'etiquetas');
        $mpdf = $this->mpdf();
        $mpdf->WriteHTML(view('pdf.orden', compact('orden'))->render());
        return $this->salida($mpdf, "OT-{$orden->numero}.pdf");
    }

    public function despacho(Despacho $despacho)
    {
        $despacho->load('ordenTrabajo.certificados');
        $mpdf = $this->mpdf();
        $mpdf->WriteHTML(view('pdf.despacho', compact('despacho'))->render());
        return $this->salida($mpdf, "Despacho-{$despacho->numero}.pdf");
    }

    public function certificado(Certificado $certificado)
    {
        $certificado->load('ordenTrabajo');
        $mpdf = $this->mpdf();
        $mpdf->WriteHTML(view('pdf.certificado', compact('certificado'))->render());
        return $this->salida($mpdf, "Certificado-{$certificado->consecutivo}.pdf");
    }

    public function etiqueta(Etiqueta $etiqueta)
    {
        $etiqueta->load('ordenTrabajo');
        // La etiqueta es pequeña (formato tipo autoadhesivo 90x90 mm).
        $mpdf = $this->mpdf([
            'format'        => [90, 90],
            'margin_top'    => 5,
            'margin_bottom' => 5,
            'margin_left'   => 5,
            'margin_right'  => 5,
        ]);
        $mpdf->WriteHTML(view('pdf.etiqueta', compact('etiqueta'))->render());
        return $this->salida($mpdf, "Etiqueta-{$etiqueta->numero_lote}.pdf");
    }
}
