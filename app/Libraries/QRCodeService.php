<?php
namespace App\Libraries;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\Common\EccLevel;

class QRCodeService
{
    /**
     * Membuat QR Code dalam format SVG.
     */
    public function generate(string $kodePerangkat): string
    {
        $options = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'eccLevel'        => EccLevel::H,
            'scale'           => 10,
            'addQuietzone'    => true,
        ]);

        $qrcode = new QRCode($options);

        return $qrcode->render($kodePerangkat);
    }
}
