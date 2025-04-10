<?php

namespace App\Twig\Components;

use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;

#[AsLiveComponent]
class SuccessAlertModal extends AlertModal
{
    #[LiveProp]
    public string $type = 'success';

    public function __construct()
    {
        $this->title = 'Confirmation';
        $this->confirmButtonText = 'Confirmer';
        $this->cancelButtonText = 'Annuler';
    }
}
