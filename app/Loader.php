<?php

declare(strict_types=1);

namespace BeycanPress\AccountSwitcher;

use BeycanPress\AccountSwitcher\PluginHero\Plugin;

class Loader extends Plugin
{
    /**
     * Loader constructor.
     * @param string $pluginFile
     */
    public function __construct(string $pluginFile)
    {
        parent::__construct([
            'pluginFile' => $pluginFile,
            'pluginKey' => 'account-switcher',
            'textDomain' => 'account-switcher',
            'settingKey' => 'accountSwitcherSettings',
            'pluginVersion' => '1.0.0',
            // the icons of the modal view
            'allowedHtml' => [
                'svg' => ['color' => true],
                'polyline' => [
                    'points' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true,
                    'stroke-linecap' => true, 'stroke-linejoin' => true,
                ],
                'line' => [
                    'x1' => true, 'x2' => true, 'y1' => true, 'y2' => true, 'fill' => true, 'stroke' => true,
                    'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true,
                ],
            ],
        ]);

        new Hooks();
    }

    /**
     * @return void
     */
    public function adminProcess(): void
    {
        add_action('init', function (): void {
            new Settings();
        }, 9);
    }
}
