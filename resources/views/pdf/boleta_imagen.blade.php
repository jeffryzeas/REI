<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Boleta {{ $boleta->numero }}</title>
    <style>
        @page { size: A4 landscape; margin: 0; }
        html, body { margin:0; padding:0; background:#ffffff; }
        body { font-family: dejavusans, sans-serif; }
        .page {
            width: 297mm;
            height: 210mm;
            position: relative;
            background: #ffffff;
            overflow: hidden;
        }
        .img-wrap {
            position: absolute;
            left: 50%;
            top: 50%;
            width: {{ $anchoMm }}mm;
            height: {{ $altoMm }}mm;
            margin-left: -{{ $anchoMm/2 }}mm;
            margin-top: -{{ $altoMm/2 }}mm;
        }
        .img-wrap img {
            display:block;
            width: 100%;
            height: 100%;
        }
    </style>
</head>
<body>
<div class="page">
    <div class="img-wrap">
        <img src="{{ $imagenDataUri }}" alt="Boleta {{ $boleta->numero }}">
    </div>
</div>
</body>
</html>
