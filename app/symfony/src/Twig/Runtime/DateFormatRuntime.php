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
     * Format date.
     */
    public function formatDateLocalized(\DateTimeInterface|string $date, ?string $format = null): string
    {
        if (!$date) {
            return '';
        }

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

        if (null !== $format) {
            return $date->format($format);
        }

        $locale = $this->requestStack->getCurrentRequest()?->getLocale() ?? 'fr';

        if ('en' == $locale) {
            return $date->format('F j, Y');
        } else {
            return $date->format('j F Y');
        }
    }

    /**
     * show only month.
     */
    public function formatMonthYear(\DateTimeInterface|string $date): string
    {
        if (!$date) {
            return '';
        }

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

        $locale = $this->requestStack->getCurrentRequest()?->getLocale() ?? 'fr';

        if ('en' == $locale) {
            return $date->format('F Y');
        } else {
            return $date->format('F Y');
        }
    }

    /**
     * Format datetime.
     */
    public function formatDateTimeLocalized(\DateTimeInterface|string $date, ?string $dateFormat = null, ?string $timeFormat = null, ?string $separator = ' à '): string
    {
        if (!$date) {
            return '';
        }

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

        $locale = $this->requestStack->getCurrentRequest()?->getLocale() ?? 'fr';

        if ('en' == $locale) {
            $formattedDate = $date->format('F j, Y');
            $formattedTime = $date->format('g:i A');
        } else {
            $formattedDate = $date->format('j F Y');
            $formattedTime = $date->format('H:i');
        }

        return $formattedDate.$separator.$formattedTime;
    }

    /**
     * Format time only with timezone.
     */
    public function formatTimeWithTimezone(\DateTimeInterface|string $date, ?string $format = null, bool $showTimezone = true): string
    {
        if (!$date) {
            return '';
        }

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

        // Si un format personnalisé est fourni, utiliser DateTime::format
        if (null !== $format) {
            $formattedTime = $date->format($format);

            if ($showTimezone) {
                $timezone = $date->getTimezone()->getName();
                $formattedTime .= ' ('.$timezone.')';
            }

            return $formattedTime;
        }

        // Si on ne veut pas afficher le fuseau horaire, utiliser un format simple
        if (!$showTimezone) {
            return $date->format('H:i');
        }

        // Sinon utiliser un format direct avec le timezone
        $formattedTime = $date->format('H:i:s');
        $timezone = $date->getTimezone()->getName();
        $formattedTime .= ' ('.$timezone.')';

        return $formattedTime;
    }
}
