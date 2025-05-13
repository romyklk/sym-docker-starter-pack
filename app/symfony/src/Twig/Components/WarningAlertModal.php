<?php

namespace App\Twig\Components;

use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
class WarningAlertModal extends AlertModal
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

    #[LiveProp]
    public ?string $tokenName = null;

    #[LiveProp]
    public ?string $tokenValue = null;

    #[LiveProp]
    public ?string $statusValue = null;

    public function __construct(TranslatorInterface $translator)
    {
        parent::__construct($translator);
        $this->title = $translator->trans('app.alert_modal.warning.title');
        $this->confirmButtonText = $translator->trans('app.alert_modal.warning.confirm_button');
        $this->cancelButtonText = $translator->trans('app.alert_modal.cancel_button');
        $this->buttonText = $translator->trans('app.alert_modal.warning.button_text');
    }
}
