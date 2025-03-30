<?php

namespace App\Twig\Extension;

use App\Twig\Runtime\DateFormatRuntime;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class DateFormatExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('format_date_localized', [DateFormatRuntime::class, 'formatDateLocalized']),
            new TwigFilter('format_month_year', [DateFormatRuntime::class, 'formatMonthYear']),
            new TwigFilter('format_datetime_localized', [DateFormatRuntime::class, 'formatDateTimeLocalized']),
            new TwigFilter('format_time_with_timezone', [DateFormatRuntime::class, 'formatTimeWithTimezone']),
        ];
    }
}
