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
    public string $confirmButtonText;

    #[LiveProp]
    public string $cancelButtonText;

    public function __construct()
    {
        $this->title = 'Attention';
        $this->confirmButtonText = 'Supprimer';
        $this->cancelButtonText = 'Annuler';
    }
}
