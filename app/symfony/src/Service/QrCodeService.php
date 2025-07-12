<?php

namespace App\Service;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Label\Font\OpenSans;
use Endroid\QrCode\Label\LabelAlignment;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;

class QrCodeService
{
    public const NAME_APP = 'churchmanager.fr';

    /**
     * @throws \Endroid\QrCode\Exception\ValidationException
     */
    public function qrcode(string $url): string
    {
        $path = dirname(__DIR__, 2).'/public/';

        $builder = new Builder(
            writer: new PngWriter(),
            writerOptions: [],
            validateResult: false,
            data: $url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
            foregroundColor: new Color(117, 63, 212),
            labelText: self::NAME_APP,
            labelFont: new OpenSans(20),
            labelAlignment: LabelAlignment::Center,
            logoPath: '',
            logoResizeToWidth: 300,
            logoPunchoutBackground: true
        );

        $namePng = bin2hex(random_bytes(8)).'.png';

        $builder->build()->saveToFile($path.'uploads/qrcode/'.$namePng);
        $builder->build();

        return $namePng;
    }
}
