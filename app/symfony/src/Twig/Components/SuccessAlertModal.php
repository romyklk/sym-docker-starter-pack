<?php

namespace App\Twig\Components;

use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
class SuccessAlertModal extends AlertModal
{
    use DefaultActionTrait;

    #[LiveProp]
    public string $type = 'success';

    public function __construct(TranslatorInterface $translator)
    {
        parent::__construct($translator);
        $this->title = $translator->trans('app.alert_modal.success.title');
        $this->confirmButtonText = $translator->trans('app.alert_modal.confirm_button');
        $this->cancelButtonText = $translator->trans('app.alert_modal.cancel_button');
    }
}
