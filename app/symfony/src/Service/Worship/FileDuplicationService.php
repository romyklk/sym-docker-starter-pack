<?php

namespace App\Service\Worship;

use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Service responsable de la duplication des fichiers associés aux worships.
 */
class FileDuplicationService
{
    private string $uploadsDirectory;
    private TranslatorInterface $translator;

    public function __construct(string $worshipUploadsDirectory, TranslatorInterface $translator)
    {
        $this->uploadsDirectory = $worshipUploadsDirectory;
        $this->translator = $translator;
    }

    /**
     * Duplique un fichier et retourne le nouveau chemin.
     *
     * @throws \Exception Si la duplication échoue
     */
    public function duplicateFile(string $originalPath): string
    {
        $this->validateOriginalFile($originalPath);

        $newFileName = $this->generateUniqueFileName($originalPath);
        $this->copyFile($originalPath, $newFileName);

        return $newFileName;
    }

    /**
     * Duplique de manière sécurisée un fichier et retourne les warnings en cas d'échec.
     *
     * @return array{0: ?string, 1: array<string>} [nouveauChemin, warnings]
     */
    public function safeDuplicateFile(string $originalPath, string $fileType): array
    {
        try {
            $newPath = $this->duplicateFile($originalPath);

            return [$newPath, []];
        } catch (\Exception $e) {
            $warning = $this->translator->trans(
                'worship.duplication.warning.photo_failed',
                ['%type%' => $fileType],
                'worship'
            );

            return [null, [$warning]];
        }
    }

    /**
     * Valide l'existence du fichier original.
     */
    private function validateOriginalFile(string $originalPath): void
    {
        $fullOriginalPath = $this->getFullPath($originalPath);

        if (!file_exists($fullOriginalPath)) {
            throw new \Exception('Fichier original non trouvé: '.$fullOriginalPath);
        }
    }

    /**
     * Génère un nom de fichier unique basé sur le fichier original.
     */
    private function generateUniqueFileName(string $originalPath): string
    {
        $pathInfo = pathinfo($originalPath);

        return $pathInfo['filename'].'_'.uniqid().'.'.$pathInfo['extension'];
    }

    /**
     * Copie le fichier vers le nouveau chemin.
     */
    private function copyFile(string $originalPath, string $newFileName): void
    {
        $fullOriginalPath = $this->getFullPath($originalPath);
        $fullNewPath = $this->getFullPath($newFileName);

        if (!copy($fullOriginalPath, $fullNewPath)) {
            throw new \Exception('Impossible de copier le fichier de '.$fullOriginalPath.' vers '.$fullNewPath);
        }
    }

    /**
     * Construit le chemin complet vers un fichier.
     */
    private function getFullPath(string $relativePath): string
    {
        return $this->uploadsDirectory.'/'.$relativePath;
    }
}
