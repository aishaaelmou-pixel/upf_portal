<?php

namespace App\Services;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Facades\Storage;

class QrCodeService
{
    /**
     * Génère un QR code SVG natif avec des <rect> — compatible DomPDF.
     * Retourne un data URI "data:image/svg+xml;base64,..."
     * que DomPDF peut utiliser dans une balise <img src="...">.
     */
    public function generateDataUri(string $data, int $cellSize = 4): string
    {
        $svg = $this->buildSvgRects($data, $cellSize);
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /**
     * Génère le SVG brut (string XML) avec des rectangles noirs/blancs.
     */
    public function buildSvgRects(string $data, int $cellSize = 4): string
    {
        $qrCode = Encoder::encode($data, ErrorCorrectionLevel::M(), 'UTF-8');
        $matrix = $qrCode->getMatrix();
        $size   = $matrix->getWidth();
        $total  = $size * $cellSize;

        $svg  = '<?xml version="1.0" encoding="UTF-8"?>';
        $svg .= '<svg xmlns="http://www.w3.org/2000/svg"'
              . ' width="' . $total . '"'
              . ' height="' . $total . '"'
              . ' viewBox="0 0 ' . $total . ' ' . $total . '">';
        $svg .= '<rect width="100%" height="100%" fill="white"/>';

        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                if ($matrix->get($x, $y) === 1) {
                    $px = $x * $cellSize;
                    $py = $y * $cellSize;
                    $svg .= '<rect x="' . $px . '" y="' . $py
                          . '" width="' . $cellSize . '" height="' . $cellSize
                          . '" fill="black"/>';
                }
            }
        }

        $svg .= '</svg>';
        return $svg;
    }

    /**
     * Génère le SVG via BaconQrCode Writer (pour affichage web).
     */
    public function generateSvg(string $data): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle(200),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);
        return $writer->writeString($data);
    }

    /**
     * Sauvegarde un SVG en fichier et retourne le path.
     */
    public function generate(string $data, string $filename): string
    {
        $svg  = $this->generateSvg($data);
        $path = "public/qrcodes/{$filename}.svg";
        Storage::put($path, $svg);
        return $path;
    }

    /**
     * Génère un QR code HTML table — fallback sans images.
     */
    public function generateHtmlTable(string $data, int $cellSizePt = 2): string
    {
        $qrCode = Encoder::encode($data, ErrorCorrectionLevel::M(), 'UTF-8');
        $matrix = $qrCode->getMatrix();
        $size   = $matrix->getWidth();
        $cellPx = $cellSizePt . 'pt';
        $total  = ($size * $cellSizePt) . 'pt';

        $html  = '<table cellspacing="0" cellpadding="0" border="0" style="'
               . 'width:' . $total . ';height:' . $total . ';'
               . 'border-collapse:collapse;line-height:0;font-size:0;">';

        for ($y = 0; $y < $size; $y++) {
            $html .= '<tr>';
            for ($x = 0; $x < $size; $x++) {
                $bit   = $matrix->get($x, $y);
                $color = $bit === 1 ? '#000000' : '#ffffff';
                $html .= '<td style="width:' . $cellPx . ';height:' . $cellPx
                       . ';background:' . $color . ';padding:0;margin:0;"></td>';
            }
            $html .= '</tr>';
        }

        $html .= '</table>';
        return $html;
    }

    /**
     * Base64 SVG (legacy).
     */
    public function generateBase64(string $data): string
    {
        return 'data:image/svg+xml;base64,' . base64_encode($this->generateSvg($data));
    }
}
