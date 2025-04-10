<?php

namespace App\Twig\Components;

use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;

#[AsLiveComponent]
class WarningAlertModal extends AlertModal
{
    #[LiveProp]
    public string $type = 'warning';

    public function __construct()
    {
        $this->title = 'Attention';
        $this->confirmButtonText = 'Supprimer';
        $this->cancelButtonText = 'Annuler';
    }
}
