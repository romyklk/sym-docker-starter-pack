<?php

namespace App\Tests\Service;

use App\Service\QrCodeService;
use PHPUnit\Framework\TestCase;

final class QrCodeServiceTest extends TestCase
{
    private string $outputDir;

    protected function setUp(): void
    {
        // Répertoire public/uploads/qrcode
        $this->outputDir = dirname(__DIR__, 2) . '/public/uploads/qrcode/';

        if (!is_dir($this->outputDir)) {
            mkdir($this->outputDir, 0777, true);
        }
    }

    public function testQrcodeGeneration(): void
    {
        $qrCodeService = new QrCodeService();
        $url = 'https://churchmanager.fr/test-qr-code';

        $fileName = $qrCodeService->qrcode($url);
        $filePath = $this->outputDir . $fileName;

        // Assert that a file was created
        $this->assertFileExists($filePath);
        $this->assertStringEndsWith('.png', $fileName);
        $this->assertGreaterThan(0, filesize($filePath));

        // Clean up
        unlink($filePath);
    }
}
