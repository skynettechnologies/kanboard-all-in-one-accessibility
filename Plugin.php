<?php

namespace Kanboard\Plugin\AllinOneAccessibility;

use Kanboard\Core\Plugin\Base;
use Kanboard\Core\Translator;

class Plugin extends Base
{
    public function initialize()
    {

        $this->hook->on('template:layout:js', [
            'template' => 'plugins/AllinOneAccessibility/Assets/js/aioa.js'
        ]);
        $this->template->hook->attach('template:config:sidebar', 'allinOneAccessibility:config/sidebar');
        // Add custom route to settings page
        $this->route->addRoute(
            '/settings/allinoneaccessibility',
            'AllinOneAccessibilityController',
            'show',
            'AllinOneAccessibility'
        );
        $this->addCspRules();
    }

    public function addCspRules()
    {
        $cspRules = $this->container['cspRules'];
        $additionalSources = [
            'script-src'       => ["'self'", "'unsafe-inline'", "https://www.skynettechnologies.com"],
            'script-src-elem'  => ["'self'", "https://www.skynettechnologies.com"], // for <script src="">
            'connect-src'      => [
                "'self'",
                'https://*.skynettechnologies.com',
                'https://ada.skynettechnologies.us',
                'https://*.googleapis.com',
                'https://vlibras.gov.br'
            ],
            'style-src'        => ["'self'", "'unsafe-inline'", "https://fonts.googleapis.com", "https://fonts.gstatic.com"],
            'img-src'          => ["'self'", "data:", "https://www.skynettechnologies.com", "https://ada.skynettechnologies.us"],
            'font-src'         => ["'self'", "https://www.skynettechnologies.com", "https://*.gstatic.com"],
            'default-src'      => ["'self'", "data:"]
        ];

        foreach ($additionalSources as $directive => $sources) {
            if (isset($cspRules[$directive])) {
                $cspRules[$directive] = implode(' ', array_unique(array_merge(
                    explode(' ', $cspRules[$directive]),
                    $sources
                )));
            } else {
                $cspRules[$directive] = implode(' ', $sources);
            }
        }
        $this->container['cspRules'] = $cspRules;
    }

    public function onStartup()
    {
        Translator::load(
            $this->languageModel->getCurrentLanguage(),
            __DIR__ . '/Locale'
        );
    }

    public function getPluginName()
    {
        return 'All in One Accessibility®';
    }

    public function getPluginDescription()
    {
        return t('Quick Web Accessibility Implementation with All In One Accessibility!');
    }

    public function getPluginAuthor()
    {
        return 'Skynet Technologies USA LLC';
    }

    public function getPluginVersion()
    {
        return '1.0.0';
    }

    public function getCompatibleVersion()
    {
        return '>=1.2.20';
    }

    public function getPluginHomepage()
    {
        return 'https://github.com/skynettechnologies/kanboard-allinoneaccessibility';
    }
}
