<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class AxeptioExtension extends AbstractExtension
{
    private string $axeptioClientId;
    private string $axeptioCookiesVersion;

    public function __construct(string $axeptioClientId, string $axeptioCookiesVersion)
    {
        $this->axeptioClientId = $axeptioClientId;
        $this->axeptioCookiesVersion = $axeptioCookiesVersion;
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('axeptio_client_id', [$this, 'getAxeptioClientId']),
            new TwigFunction('axeptio_cookies_version', [$this, 'getAxeptioCookiesVersion']),
            new TwigFunction('axeptio_settings_json', [$this, 'getAxeptioSettingsJson']),
        ];
    }

    public function getAxeptioClientId(): string
    {
        return $this->axeptioClientId;
    }

    public function getAxeptioCookiesVersion(): string
    {
        return $this->axeptioCookiesVersion;
    }

    public function getAxeptioSettingsJson(): string
    {
        $settings = [
            'clientId' => $this->axeptioClientId,
            'cookiesVersion' => $this->axeptioCookiesVersion,
            'googleConsentMode' => [
                'default' => [
                    'analytics_storage' => 'denied',
                    'ad_storage' => 'denied',
                    'ad_user_data' => 'denied',
                    'ad_personalization' => 'denied',
                    'wait_for_update' => 500,
                ],
            ],
        ];

        return json_encode($settings);
    }
}
