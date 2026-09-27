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

    /** Orden de Trabajo con diseño HTML exacto en dos páginas Carta. */
    public function orden(OrdenTrabajo $orden)
    {
        $orden->load('despachos', 'certificados', 'etiquetas');
        return view('ordenes.pdf_capture', compact('orden'));
    }

    /** Recibe dos capturas JPG y construye un PDF Carta de exactamente 2 páginas. */
    public function ordenImagen(\Illuminate\Http\Request $request, OrdenTrabajo $orden)
    {
        $request->validate([
            'pagina1' => 'required|file|mimes:jpg,jpeg|max:15360',
            'pagina2' => 'required|file|mimes:jpg,jpeg|max:15360',
        ]);

        $jpegs = [];
        $infos = [];
        foreach (['pagina1', 'pagina2'] as $campo) {
            $jpeg = file_get_contents($request->file($campo)->getRealPath());
            $info = @getimagesizefromstring($jpeg);
            if (! $info || empty($info[0]) || empty($info[1]) || ($info['mime'] ?? '') !== 'image/jpeg') {
                abort(422, 'Una de las páginas de la Orden no es una imagen JPG válida.');
            }
            if ((int)$info[0] < 500 || (int)$info[1] < 700 || strlen($jpeg) < 2000) {
                abort(422, 'Una de las páginas de la Orden está vacía o incompleta.');
            }
            $jpegs[] = $jpeg;
            $infos[] = [(int)$info[0], (int)$info[1]];
        }

        $pageW = 612.0; $pageH = 792.0;
        $fmt = static fn (float $n): string => rtrim(rtrim(number_format($n, 3, '.', ''), '0'), '.');
        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [];
        $add = static function (int $n, string $content) use (&$pdf, &$offsets): void {
            $offsets[$n] = strlen($pdf);
            $pdf .= $n . " 0 obj\n" . $content . "\nendobj\n";
        };

        $add(1, '<< /Type /Catalog /Pages 2 0 R >>');
        $add(2, '<< /Type /Pages /Kids [4 0 R 7 0 R] /Count 2 >>');

        $add(3, '<< /Type /XObject /Subtype /Image /Width '.$infos[0][0].' /Height '.$infos[0][1]
            .' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length '.strlen($jpegs[0])
            .">>\nstream\n".$jpegs[0]."\nendstream");
        $add(4, '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 '.$fmt($pageW).' '.$fmt($pageH).'] '
            .'/Resources << /XObject << /Im0 3 0 R >> /ProcSet [/PDF /ImageC] >> /Contents 5 0 R >>');
        $c1 = "q\n".$fmt($pageW).' 0 0 '.$fmt($pageH)." 0 0 cm\n/Im0 Do\nQ\n";
        $add(5, '<< /Length '.strlen($c1).">>\nstream\n".$c1.'endstream');

        $add(6, '<< /Type /XObject /Subtype /Image /Width '.$infos[1][0].' /Height '.$infos[1][1]
            .' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length '.strlen($jpegs[1])
            .">>\nstream\n".$jpegs[1]."\nendstream");
        $add(7, '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 '.$fmt($pageW).' '.$fmt($pageH).'] '
            .'/Resources << /XObject << /Im0 6 0 R >> /ProcSet [/PDF /ImageC] >> /Contents 8 0 R >>');
        $c2 = "q\n".$fmt($pageW).' 0 0 '.$fmt($pageH)." 0 0 cm\n/Im0 Do\nQ\n";
        $add(8, '<< /Length '.strlen($c2).">>\nstream\n".$c2.'endstream');

        $xref = strlen($pdf);
        $pdf .= "xref\n0 9\n0000000000 65535 f \n";
        for ($i=1; $i<=8; $i++) $pdf .= sprintf('%010d 00000 n ', $offsets[$i])."\n";
        $pdf .= "trailer\n<< /Size 9 /Root 1 0 R >>\nstartxref\n".$xref."\n%%EOF\n";

        $nombre = 'OT-' . preg_replace('/[^A-Za-z0-9_-]/', '-', $orden->numero) . '.pdf';
        return response($pdf)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="'.$nombre.'"')
            ->header('Content-Length', (string) strlen($pdf))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    /**
     * El PDF de Despacho usa captura del HTML institucional para conservar
     * exactamente Grid/Flex, bordes, colores y posiciones del diseño Carta.
     */
    public function despacho(Despacho $despacho)
    {
        $despacho->load('ordenTrabajo.certificados');
        return view('despachos.pdf_capture', compact('despacho'));
    }

    /** Recibe la captura JPG y la coloca exactamente en una hoja Carta. */
    public function despachoImagen(\Illuminate\Http\Request $request, Despacho $despacho)
    {
        $request->validate(['imagen' => 'required|file|mimes:jpg,jpeg|max:15360']);

        $jpeg = file_get_contents($request->file('imagen')->getRealPath());
        $info = @getimagesizefromstring($jpeg);
        if (! $info || empty($info[0]) || empty($info[1]) || ($info['mime'] ?? '') !== 'image/jpeg') {
            abort(422, 'La captura recibida no es una imagen JPG válida.');
        }
        $imgW = (int) $info[0];
        $imgH = (int) $info[1];
        if ($imgW < 500 || $imgH < 700 || strlen($jpeg) < 2000) {
            abort(422, 'La captura del despacho está vacía o incompleta.');
        }

        // Carta vertical: 8.5 x 11 pulgadas. La captura tiene exactamente la
        // misma proporción (816 x 1056), por lo que no se recorta ni deforma.
        $pageW = 612.0;
        $pageH = 792.0;
        $fmt = static fn (float $n): string => rtrim(rtrim(number_format($n, 3, '.', ''), '0'), '.');

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [];
        $add = static function (int $n, string $content) use (&$pdf, &$offsets): void {
            $offsets[$n] = strlen($pdf);
            $pdf .= $n . " 0 obj\n" . $content . "\nendobj\n";
        };

        $add(1, '<< /Type /Catalog /Pages 2 0 R >>');
        $add(2, '<< /Type /Pages /Kids [4 0 R] /Count 1 >>');
        $add(3,
            '<< /Type /XObject /Subtype /Image /Width ' . $imgW . ' /Height ' . $imgH
            . ' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ' . strlen($jpeg)
            . ">>\nstream\n" . $jpeg . "\nendstream"
        );
        $add(4,
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' . $fmt($pageW) . ' ' . $fmt($pageH) . '] '
            . '/Resources << /XObject << /Im0 3 0 R >> /ProcSet [/PDF /ImageC] >> /Contents 5 0 R >>'
        );
        $content = "q\n" . $fmt($pageW) . ' 0 0 ' . $fmt($pageH) . " 0 0 cm\n/Im0 Do\nQ\n";
        $add(5, '<< /Length ' . strlen($content) . ">>\nstream\n" . $content . 'endstream');

        $xref = strlen($pdf);
        $pdf .= "xref\n0 6\n0000000000 65535 f \n";
        for ($i = 1; $i <= 5; $i++) $pdf .= sprintf('%010d 00000 n ', $offsets[$i]) . "\n";
        $pdf .= "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n" . $xref . "\n%%EOF\n";

        $nombre = 'Despacho-' . preg_replace('/[^A-Za-z0-9_-]/', '-', $despacho->numero) . '.pdf';
        return response($pdf)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $nombre . '"')
            ->header('Content-Length', (string) strlen($pdf))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    /** Certificado en diseño HTML exacto, capturado por el navegador. */
    public function certificado(Certificado $certificado)
    {
        $certificado->load('ordenTrabajo');
        return view('certificados.pdf_capture', compact('certificado'));
    }

    /** Recibe la captura JPG del Certificado y la coloca en una hoja Carta. */
    public function certificadoImagen(\Illuminate\Http\Request $request, Certificado $certificado)
    {
        $request->validate(['imagen' => 'required|file|mimes:jpg,jpeg|max:15360']);

        $jpeg = file_get_contents($request->file('imagen')->getRealPath());
        $info = @getimagesizefromstring($jpeg);
        if (! $info || empty($info[0]) || empty($info[1]) || ($info['mime'] ?? '') !== 'image/jpeg') {
            abort(422, 'La captura recibida no es una imagen JPG válida.');
        }
        $imgW = (int) $info[0];
        $imgH = (int) $info[1];
        if ($imgW < 500 || $imgH < 700 || strlen($jpeg) < 2000) {
            abort(422, 'La captura del certificado está vacía o incompleta.');
        }

        $pageW = 612.0;
        $pageH = 792.0;
        $fmt = static fn (float $n): string => rtrim(rtrim(number_format($n, 3, '.', ''), '0'), '.');

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [];
        $add = static function (int $n, string $content) use (&$pdf, &$offsets): void {
            $offsets[$n] = strlen($pdf);
            $pdf .= $n . " 0 obj\n" . $content . "\nendobj\n";
        };
        $add(1, '<< /Type /Catalog /Pages 2 0 R >>');
        $add(2, '<< /Type /Pages /Kids [4 0 R] /Count 1 >>');
        $add(3, '<< /Type /XObject /Subtype /Image /Width ' . $imgW . ' /Height ' . $imgH
            . ' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ' . strlen($jpeg)
            . ">>\nstream\n" . $jpeg . "\nendstream");
        $add(4, '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' . $fmt($pageW) . ' ' . $fmt($pageH) . '] '
            . '/Resources << /XObject << /Im0 3 0 R >> /ProcSet [/PDF /ImageC] >> /Contents 5 0 R >>');
        $content = "q\n" . $fmt($pageW) . ' 0 0 ' . $fmt($pageH) . " 0 0 cm\n/Im0 Do\nQ\n";
        $add(5, '<< /Length ' . strlen($content) . ">>\nstream\n" . $content . 'endstream');
        $xref = strlen($pdf);
        $pdf .= "xref\n0 6\n0000000000 65535 f \n";
        for ($i = 1; $i <= 5; $i++) $pdf .= sprintf('%010d 00000 n ', $offsets[$i]) . "\n";
        $pdf .= "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n" . $xref . "\n%%EOF\n";

        $nombre = 'Certificado-' . preg_replace('/[^A-Za-z0-9_-]/', '-', $certificado->consecutivo) . '.pdf';
        return response($pdf)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $nombre . '"')
            ->header('Content-Length', (string) strlen($pdf))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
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
