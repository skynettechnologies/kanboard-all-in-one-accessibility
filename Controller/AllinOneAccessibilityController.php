<?php

namespace Kanboard\Plugin\AllinOneAccessibility\Controller;

use Kanboard\Controller\BaseController;

/**
 * AllinOneAccessibility Controller
 *
 * @author Skynet Technologies USA LLC
 */
class AllinOneAccessibilityController extends BaseController
{
    /**
     * Show the All in One Accessibility settings page
     *
     * @access public
     */
    public function show()
    {
        $this->response->html($this->helper->layout->config('allinOneAccessibility:config/settings', [
            'title' => t('Settings') . ' › ' . t('All in One Accessibility®'),
        ]));
    }

}
