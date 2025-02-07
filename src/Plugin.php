<?php

namespace esign\craftformiewhiseintegration;

use craft\base\Event;
use craft\base\Plugin as BasePlugin;
use esign\craftformiewhiseintegration\integrations\crm\Whise;
use esign\craftformiewhiseintegration\models\Settings;
use verbb\formie\events\RegisterIntegrationsEvent;
use verbb\formie\services\Integrations;

/**
 * Formie Whise Integration plugin
 *
 * @method static Plugin getInstance()
 * @method Settings getSettings()
 * @author dieter.vanhove@dynamate.be <support@esign.eu>
 * @copyright dieter.vanhove@dynamate.be
 * @license MIT
 */
class Plugin extends BasePlugin
{
    public string $schemaVersion = '1.0.0';

    public function init(): void
    {
        parent::init();

        $this->attachEventHandlers();
    }

    private function attachEventHandlers(): void
    {
        Event::on(
            Integrations::class,
            Integrations::EVENT_REGISTER_INTEGRATIONS,
            function(RegisterIntegrationsEvent $event) {
                $event->crm[] = Whise::class;
            });
    }
}
