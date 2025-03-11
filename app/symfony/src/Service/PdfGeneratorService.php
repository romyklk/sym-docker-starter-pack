<?php

namespace App\Service;

use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\HttpKernel\KernelInterface;
use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

class PdfGeneratorService
{
    public function __construct(private readonly Environment $twig, private readonly KernelInterface $kernel)
    {
    }

    /**
     * Generate a PDF file from a Twig template.
     *
     * @param string               $documentName The name of the generated document
     * @param string               $template     The path to the Twig template
     * @param array<string, mixed> $data         The data to pass to the template
     * @param bool                 $stream       Whether to stream the PDF to the browser or not
     *
     * @return string The PDF content or the path to the generated file
     */
    public function generatePdf(string $documentName, string $template, array $data, bool $stream = false): string
    {
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        try {
            $html = $this->twig->render($template, $data);
        } catch (LoaderError|RuntimeError|SyntaxError $e) {
            throw new \RuntimeException($e->getMessage());
        }

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $stream ? $dompdf->output() : $dompdf->stream($documentName.'.pdf', ['Attachment' => false]);
    }

    public function imageToBase64(string $relativePath): string
    {
        $absolutePath = $this->kernel->getProjectDir().'/public/'.ltrim($relativePath, '/');

        if (!file_exists($absolutePath)) {
            throw new \RuntimeException("L'image spécifiée est introuvable : $absolutePath");
        }

        $type = pathinfo($absolutePath, PATHINFO_EXTENSION);
        $data = file_get_contents($absolutePath);

        return 'data:image/'.$type.';base64,'.base64_encode($data);
    }
}
