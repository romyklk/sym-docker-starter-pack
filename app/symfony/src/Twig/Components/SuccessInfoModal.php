<?php

namespace App\Twig\Components;

use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
class SuccessInfoModal extends AlertModal
{
    use DefaultActionTrait;

    #[LiveProp]
    public string $type = 'success-info';

    #[LiveProp]
    public string $buttonClass = 'btn-info btn-pill shadow-sm';

    public function __construct()
    {
        $this->title = 'Information';
        $this->confirmButtonText = 'Confirmer';
        $this->cancelButtonText = 'Annuler';
    }
}
