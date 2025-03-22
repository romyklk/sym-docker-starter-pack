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

    /**
     * Format datetime with both date and time according to user's locale.
     */
    public function formatDateTimeLocalized(\DateTimeInterface|string $date, ?string $dateFormat = null, ?string $timeFormat = null, ?string $separator = ' à '): string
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

        // Format date part
        $dateFormatter = new \IntlDateFormatter(
            $locale,
            $dateFormat ?? \IntlDateFormatter::LONG,
            \IntlDateFormatter::NONE,
            null,
            null,
            null
        );

        $formattedDate = $dateFormatter->format($date);

        // Format time part
        $timeFormatter = new \IntlDateFormatter(
            $locale,
            \IntlDateFormatter::NONE,
            $timeFormat ?? \IntlDateFormatter::SHORT,
            null,
            null,
            null
        );

        $formattedTime = $timeFormatter->format($date);

        // Combine with the separator
        return $formattedDate.$separator.$formattedTime;
    }
}
