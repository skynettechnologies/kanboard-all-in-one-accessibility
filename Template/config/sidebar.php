<li <?= $this->app->checkMenuSelection('AllinOneAccessibilityController', 'show', 'AllinOneAccessibility') ?>>
    <?= $this->url->link(t('All in One Accessibility®'), 'AllinOneAccessibilityController', 'show', ['plugin' => 'AllinOneAccessibility']) ?>
</li>
