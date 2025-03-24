<?php

namespace App\Service;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DocumentService
{
    /**
     * @param array<string> $inlineMimeTypes
     */
    public function __construct(
        #[Autowire('%app.uploads_directory%')]
        private string $uploadsDirectory,
        #[Autowire('%app.default_mime_types%')]
        private array $inlineMimeTypes = [],
    ) {
    }

    /**
     * @throws NotFoundHttpException
     */
    public function getDocumentResponse(string $documentName, string $uploadDir = 'expense_documents'): BinaryFileResponse
    {
        $documentPath = $this->uploadsDirectory.'/'.$uploadDir.'/'.$documentName;

        if (!file_exists($documentPath)) {
            throw new NotFoundHttpException('Le fichier n\'existe pas');
        }

        $mimeType = mime_content_type($documentPath);

        $response = new BinaryFileResponse($documentPath);
        $response->headers->set('Content-Type', $mimeType);

        $fileExtension = pathinfo($documentName, PATHINFO_EXTENSION);
        $disposition = in_array(strtolower($fileExtension), $this->inlineMimeTypes)
            ? ResponseHeaderBag::DISPOSITION_INLINE
            : ResponseHeaderBag::DISPOSITION_ATTACHMENT;

        $response->setContentDisposition(
            $disposition,
            $documentName
        );

        return $response;
    }
}
