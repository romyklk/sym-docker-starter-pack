<?php

namespace App\Twig\Extension;

use App\Twig\Runtime\AvatarRuntime;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class AvatarExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('show_avatar', [AvatarRuntime::class, 'showAvatar']),
            new TwigFunction('show_logo', [AvatarRuntime::class, 'showLogo']),
        ];
    }
}
