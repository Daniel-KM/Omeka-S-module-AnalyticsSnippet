<?php declare(strict_types=1);

namespace AnalyticsSnippet;

return [
    'form_elements' => [
        'invokables' => [
            Form\SettingsFieldset::class => Form\SettingsFieldset::class,
            Form\SiteSettingsFieldset::class => Form\SiteSettingsFieldset::class,
        ],
    ],
    'translator' => [
        'translation_file_patterns' => [
            [
                'type' => \Laminas\I18n\Translator\Loader\Gettext::class,
                'base_dir' => dirname(__DIR__) . '/language',
                'pattern' => '%s.mo',
                'text_domain' => null,
            ],
        ],
    ],
    'analyticssnippet' => [
        'settings' => [
            'analyticssnippet_inline_public' => '',
            'analyticssnippet_inline_admin' => '',
            // Position is "body_end" or "head_end" (recommended).
            'analyticssnippet_position' => 'head_end',
            // Technical pages and machine requests. The images (info.json) and
            // the files are tracked.
            'analyticssnippet_excluded_paths' => [
                '*/atom',
                '*/rss',
                '*/sitemap*.xml',
                '*/suggest',
                '/.well-known',
                '/access/authorize',
                '/api',
                '/api-local',
                '/atom',
                '/bot-challenge',
                '/cas',
                '/create-password',
                '/favicon.ico',
                '/feed',
                '/forgot-password',
                '/iiif-search',
                '/login',
                '/logout',
                '/maintenance',
                '/oai',
                '/oembed',
                '/robots.txt',
                '/rss',
                '/saml',
                '/security.txt',
                '/session-token',
                '/sparql',
                '/sso',
                '/unapi',
                '/uri-dereferencer',
                '/validate',
            ],
            // Ips or cidr ranges of the reverse proxies in front of the server.
            // Privacy of the ip sent to the trackers: "clear", "partial_3",
            // "partial_2", "partial_1" or "anonymous".
            'analyticssnippet_ip_privacy' => 'clear',
        ],
        'site_settings' => [
            'analyticssnippet_inline_public' => '',
            'analyticssnippet_position' => 'head_end',
        ],
        'trackers' => [
            'default' => Tracker\InlineScript::class,
        ],
        // Routes that are never tracked, for example a technical page of a
        // module. Other modules can append their own routes.
        'excluded_routes' => [],
    ],
];
