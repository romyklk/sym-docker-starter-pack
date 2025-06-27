<?php

namespace App\Twig\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent('tab_component_with_anchors')]
class TabComponentWithAnchors
{
    /**
     * @var array<int, array{id: string, title: string, icon: string}>
     */
    public array $tabs = [];

    public string $activeTab = '';

    public string $storageKey = 'tabsNavigation';

    public function getActiveTabId(): string
    {
        if (empty($this->activeTab) && !empty($this->tabs)) {
            return $this->tabs[0]['id'];
        }

        return $this->activeTab;
    }
}
