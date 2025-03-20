<?php

namespace App\Twig\Runtime;

use DateTime;
use Symfony\Component\HttpFoundation\RequestStack;
use Twig\Extension\RuntimeExtensionInterface;

class DateFormatRuntime implements RuntimeExtensionInterface
{
    public function __construct(
        private RequestStack $requestStack,
    ) {
    }

    /**
     * Format date according to user's locale.
     */
    public function formatDateLocalized(\DateTimeInterface|string $date, ?string $format = null): string
    {
        if (!$date) {
            return '';
        }

        // Convert string timestamp to DateTime if necessary
        if (is_string($date)) {
            if (is_numeric($date)) {
                $date = (new \DateTime())->setTimestamp((int) $date);
            } else {
                try {
                    $date = new \DateTime($date);
                } catch (\Exception $e) {
                    return '';
                }
            }
        }

        // Get locale from session, default to fr if not set
        $locale = $this->requestStack->getCurrentRequest()?->getLocale() ?? 'fr';

        // Format options
        $intlDateFormatter = new \IntlDateFormatter(
            $locale,
            \IntlDateFormatter::LONG,
            \IntlDateFormatter::NONE,
            null,
            null,
            $format
        );

        return $intlDateFormatter->format($date);
    }

    /**
     * Format date to show only month and year according to user's locale.
     */
    public function formatMonthYear(\DateTimeInterface|string $date): string
    {
        if (!$date) {
            return '';
        }

        // Convert string timestamp to DateTime if necessary
        if (is_string($date)) {
            if (is_numeric($date)) {
                $date = (new \DateTime())->setTimestamp((int) $date);
            } else {
                try {
                    $date = new \DateTime($date);
                } catch (\Exception $e) {
                    return '';
                }
            }
        }

        // Get locale from session, default to fr if not set
        $locale = $this->requestStack->getCurrentRequest()?->getLocale() ?? 'fr';

        // Format month and year only
        $formatter = new \IntlDateFormatter(
            $locale,
            \IntlDateFormatter::LONG,
            \IntlDateFormatter::NONE,
            null,
            null,
            'MMMM yyyy'
        );

        return $formatter->format($date);
    }
}
