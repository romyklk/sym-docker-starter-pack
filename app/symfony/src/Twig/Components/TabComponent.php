<?php

namespace App\Twig\Components;

use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent('tab_component')]
class TabComponent
{
    use DefaultActionTrait;

    /**
     * @var array<int, array{id: string, title: string, icon: string, redirectUrl?: string}>
     */
    #[LiveProp]
    public array $tabs = [];

    #[LiveProp]
    public string $activeTab = '';

    #[LiveProp]
    public string $storageKey = 'activeTabKey';

    public function getActiveTabId(): string
    {
        if (empty($this->activeTab) && !empty($this->tabs)) {
            return $this->tabs[0]['id'];
        }

        return $this->activeTab;
    }

    #[LiveAction]
    public function switchTab(string $tabId): void
    {
        $this->activeTab = $tabId;
    }

    #[LiveAction]
    public function redirect(string $url): void
    {
        $this->addTurboResponseHeader($url);
    }

    private function addTurboResponseHeader(string $url): void
    {
        header('Turbo-Location: '.$url);
    }
}
