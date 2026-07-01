<?php

// Static defaults mapped to the modern Indigo/Slate palette
$primary = '#4f46e5'; // Indigo 600 (Main brand color)
$primary_light = '#eef2ff'; // Indigo 50 (Soft backgrounds)
$primary_dark_text = '#a5b4fc'; // Indigo 300 (Readable on dark)

$sidebar_rail_bg = '#1e1b4b'; // Indigo 950 (Deep professional sidebar)
$sidebar_rail_bg_dark = '#020617'; // Slate 950 (Very dark for OLED/Dark mode)

$sidebar_icon_color = '#ffffff';
$sidebar_icon_color_dark = '#ffffff';

$secondary = '#64748b'; // Slate 500
$success = '#10b981'; // Emerald 500
$danger = '#f43f5e'; // Rose 500 (Used for urgent tags)
$warning = '#f59e0b'; // Amber 500
$info = '#0ea5e9'; // Sky 500

$toast_success = '#10b981';
$toast_error = '#f43f5e';
$toast_warning = '#f59e0b';

return [
    'primary' => $primary,
    'primary_light' => $primary_light,
    'primary_dark_text' => $primary_dark_text,
    'secondary' => $secondary,
    'success' => $success,
    'danger' => $danger,
    'warning' => $warning,
    'info' => $info,

    'toast_success' => $toast_success,
    'toast_error' => $toast_error,
    'toast_warning' => $toast_warning,

    'admin' => [
        'sidebar_bg' => '#ffffff',
        'sidebar_bg_dark' => '#0f172a', // Slate 900
        'sidebar_border' => '#f1f5f9', // Slate 100
        'sidebar_border_dark' => '#1e293b', // Slate 800

        'sidebar_rail_bg' => $sidebar_rail_bg,
        'sidebar_rail_bg_dark' => $sidebar_rail_bg_dark,

        'header_bg' => '#ffffffcc', // White / 80% with blur
        'header_bg_dark' => '#0f172acc',
        'sidebar_icon_color' => $sidebar_icon_color,
        'sidebar_icon_color_dark' => $sidebar_icon_color_dark,

        'active_item_bg' => $primary_light,
        'active_item_text' => $primary,
        'active_item_border' => $primary,

        'active_item_bg_dark' => '#4f46e525', // ~15% opacity Indigo
        'active_item_text_dark' => $primary_dark_text,
        'active_item_border_dark' => $primary_dark_text,

        'content_bg' => '#f8fafc', // Slate 50
        'content_bg_dark' => '#020617', // Slate 950

        'card_bg' => '#ffffff',
        'card_bg_dark' => '#0f172a',
        'card_border' => '#f1f5f9',
        'card_border_dark' => '#1e293b',
    ],

    // Mapping for CSS Variables in app.blade.php
    'css_vars' => [
        '--brand-primary' => ['key' => 'primary', 'default' => $primary],
        '--brand-secondary' => ['key' => 'secondary', 'default' => $secondary],
        '--brand-success' => ['key' => 'success', 'default' => $success],
        '--brand-danger' => ['key' => 'danger', 'default' => $danger],
        '--brand-warning' => ['key' => 'warning', 'default' => $warning],
        '--brand-info' => ['key' => 'info', 'default' => $info],

        '--toast-success' => ['key' => 'toast_success', 'default' => $toast_success],
        '--toast-error' => ['key' => 'toast_error', 'default' => $toast_error],
        '--toast-warning' => ['key' => 'toast_warning', 'default' => $toast_warning],

        '--admin-sidebar-bg' => ['key' => 'admin_sidebar_bg', 'default' => '#ffffff'],
        '--admin-sidebar-bg-dark' => ['key' => 'admin_sidebar_bg_dark', 'default' => '#0f172a'],
        '--admin-sidebar-border' => ['key' => 'admin_sidebar_border', 'default' => '#f1f5f9'],
        '--admin-sidebar-border-dark' => ['key' => 'admin_sidebar_border_dark', 'default' => '#1e293b'],

        '--admin-sidebar-rail-bg' => ['key' => 'sidebar_rail_bg', 'default' => $sidebar_rail_bg],
        '--admin-sidebar-rail-bg-dark' => ['key' => 'sidebar_rail_bg_dark', 'default' => $sidebar_rail_bg_dark],

        '--admin-sidebar-icon' => ['key' => 'sidebar_icon_color', 'default' => $sidebar_icon_color],
        '--admin-sidebar-icon-dark' => ['key' => 'sidebar_icon_color_dark', 'default' => $sidebar_icon_color_dark],

        '--admin-header-bg' => ['key' => 'admin_header_bg', 'default' => '#ffffffcc'],
        '--admin-header-bg-dark' => ['key' => 'admin_header_bg_dark', 'default' => '#0f172acc'],

        '--admin-active-item-bg' => ['key' => 'primary_light', 'default' => $primary_light],
        '--admin-active-item-text' => ['key' => null, 'default' => 'var(--brand-primary)'],
        '--admin-active-item-border' => ['key' => null, 'default' => 'var(--brand-primary)'],

        '--admin-active-item-bg-dark' => ['key' => null, 'default' => 'rgba(79, 70, 229, 0.15)'],
        '--admin-active-item-text-dark' => ['key' => 'primary_dark_text', 'default' => $primary_dark_text],
        '--admin-active-item-border-dark' => ['key' => null, 'default' => 'color-mix(in srgb, var(--brand-primary), white 20%)'],

        '--admin-content-bg' => ['key' => 'admin_content_bg', 'default' => '#f8fafc'],
        '--admin-content-bg-dark' => ['key' => 'admin_content_bg_dark', 'default' => '#020617'],

        '--admin-card-bg' => ['key' => 'admin_card_bg', 'default' => '#ffffff'],
        '--admin-card-bg-dark' => ['key' => 'admin_card_bg_dark', 'default' => '#0f172a'],
        '--admin-card-border' => ['key' => 'admin_card_border', 'default' => '#f1f5f9'],
        '--admin-card-border-dark' => ['key' => 'admin_card_border_dark', 'default' => '#1e293b'],
    ],
];
