<?php

namespace App\Twig\Components;

use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
class AlertModal
{
    public string $title = '';
    public string $message = '';
    public string $detailMessage = '';
    public string $confirmButtonText;
    public string $cancelButtonText;
    public string $confirmUrl = '#';
    public string $type = 'default';
    public string $buttonText;
    private string $uniqueId;
    private TranslatorInterface $translator;

    public function __construct(TranslatorInterface $translator)
    {
        $this->translator = $translator;
        $this->uniqueId = bin2hex(random_bytes(16));
        $this->confirmButtonText = $this->translator->trans('app.alert_modal.confirm_button');
        $this->cancelButtonText = $this->translator->trans('app.alert_modal.cancel_button');
        $this->buttonText = $this->translator->trans('app.alert_modal.button_text');
    }

    /**
     * Retourne l'ID modal complet (type-modal-id).
     */
    public function getModalId(): string
    {
        return $this->type.'-modal-'.$this->uniqueId;
    }

    /**
     * Retourne la traduction du type sélectionné.
     */
    public function getTypeLabel(): string
    {
        return $this->translator->trans('app.alert_modal.type.'.$this->type);
    }
}
