<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class ShareExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('share_facebook_url', [$this, 'shareFacebookUrl']),
            new TwigFunction('share_twitter_url', [$this, 'shareTwitterUrl']),
            new TwigFunction('share_email_url', [$this, 'shareEmailUrl']),
        ];
    }

    public function shareFacebookUrl(string $url, string $title = ''): string
    {
        $params = [
            'u' => $url,
        ];

        if (!empty($title)) {
            $params['quote'] = $title;
        }

        return 'https://www.facebook.com/sharer/sharer.php?' . http_build_query($params);
    }

    public function shareTwitterUrl(string $url, string $text = ''): string
    {
        $params = [
            'url' => $url,
        ];

        if (!empty($text)) {
            $params['text'] = $text;
        }

        return 'https://twitter.com/intent/tweet?' . http_build_query($params);
    }

    public function shareEmailUrl(string $subject, string $body): string
    {
        $params = [
            'subject' => $subject,
            'body' => $body,
        ];

        return 'mailto:?' . http_build_query($params);
    }
}
