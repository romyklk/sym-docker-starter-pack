<?php

namespace App\Twig\Components;

use Symfony\Contracts\Translation\TranslatorInterface;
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

    public function __construct(TranslatorInterface $translator)
    {
        parent::__construct($translator);
        $this->title = $translator->trans('app.alert_modal.success_info.title');
        $this->confirmButtonText = $translator->trans('app.alert_modal.confirm_button');
        $this->cancelButtonText = $translator->trans('app.alert_modal.cancel_button');
        $this->type = 'info';
    }
}
