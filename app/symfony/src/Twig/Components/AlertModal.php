<?php

namespace App\Twig\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
class AlertModal
{
    public string $title = '';
    public string $message = '';
    public string $detailMessage = '';
    public string $confirmButtonText = 'Confirmer';
    public string $cancelButtonText = 'Annuler';
    public string $confirmUrl = '#';
    public string $type = 'default';
    public string $buttonText = 'Action';
}
