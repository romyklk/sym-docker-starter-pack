<?php

/**
 * Returns the importmap for this application.
 *
 * - "path" is a path inside the asset mapper system. Use the
 *     "debug:asset-map" command to see the full list of paths.
 *
 * - "entrypoint" (JavaScript only) set to true for any module that will
 *     be used as an "entrypoint" (and passed to the importmap() Twig function).
 *
 * The "importmap:require" command can be used to add new entries to this file.
 */
return [
    'app' => [
        'path' => './assets/app.js',
        'entrypoint' => true,
    ],
    '@symfony/stimulus-bundle' => [
        'path' => './vendor/symfony/stimulus-bundle/assets/dist/loader.js',
    ],
    '@hotwired/stimulus' => [
        'version' => '3.2.2',
    ],
    '@hotwired/turbo' => [
        'version' => '8.0.13',
    ],
    'stimulus-use' => [
        'version' => '0.52.3',
    ],
    'chart.js' => [
        'version' => '4.4.8',
    ],
    '@kurkle/color' => [
        'version' => '0.3.4',
    ],
    '@symfony/ux-live-component' => [
        'path' => './vendor/symfony/ux-live-component/assets/dist/live_controller.js',
    ],
    'tom-select' => [
        'version' => '2.4.3',
    ],
    '@orchidjs/sifter' => [
        'version' => '1.1.0',
    ],
    '@orchidjs/unicode-variants' => [
        'version' => '1.1.2',
    ],
    'tom-select/dist/css/tom-select.default.min.css' => [
        'version' => '2.4.3',
        'type' => 'css',
    ],
    'tom-select/dist/css/tom-select.default.css' => [
        'version' => '2.4.3',
        'type' => 'css',
    ],
    '@fullcalendar/core' => [
        'version' => '6.1.17',
    ],
    'preact' => [
        'version' => '10.12.1',
    ],
    'preact/compat' => [
        'version' => '10.12.1',
    ],
    'preact/hooks' => [
        'version' => '10.12.1',
    ],
    '@fullcalendar/daygrid' => [
        'version' => '6.1.17',
    ],
    '@fullcalendar/core/index.js' => [
        'version' => '6.1.17',
    ],
    '@fullcalendar/core/internal.js' => [
        'version' => '6.1.17',
    ],
    '@fullcalendar/core/preact.js' => [
        'version' => '6.1.17',
    ],
    '@fullcalendar/interaction' => [
        'version' => '6.1.17',
    ],
    '@fullcalendar/timegrid' => [
        'version' => '6.1.17',
    ],
    '@fullcalendar/daygrid/internal.js' => [
        'version' => '6.1.17',
    ],
    '@fullcalendar/list' => [
        'version' => '6.1.17',
    ],
];
