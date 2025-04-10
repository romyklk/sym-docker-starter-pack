<?php

namespace App\Twig\Components;

use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
class WarningAlertModal
{
    use DefaultActionTrait;

    #[LiveProp]
    public string $type = 'warning';

    #[LiveProp]
    public string $title;

    #[LiveProp]
    public string $message = '';

    #[LiveProp]
    public string $detailMessage = '';

    #[LiveProp]
    public string $confirmButtonText;

    #[LiveProp]
    public string $cancelButtonText;

    #[LiveProp]
    public string $confirmUrl = '#';

    #[LiveProp]
    public string $buttonText = 'Supprimer l\'élément';

    #[LiveProp]
    public string $buttonClass = 'btn-danger btn-pill shadow-sm';

    public function __construct()
    {
        $this->title = 'Attention';
        $this->confirmButtonText = 'Supprimer';
        $this->cancelButtonText = 'Annuler';
    }
}
