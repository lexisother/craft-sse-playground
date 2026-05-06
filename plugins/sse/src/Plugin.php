<?php

namespace lexisother\sse;

use Craft;
use craft\base\Plugin as BasePlugin;
use craft\base\Event;
use craft\web\UrlManager;
use craft\events\RegisterUrlRulesEvent;

class Plugin extends BasePlugin
{
    public bool $hasCpSection = true;

    public function init()
    {
        parent::init();

        if (Craft::$app->request->isCpRequest) {
            $this->_registerCpRoutes();
        }
    }

    private function _registerCpRoutes()
    {
        Event::on(UrlManager::class, UrlManager::EVENT_REGISTER_CP_URL_RULES, function (RegisterUrlRulesEvent $event) {
            $event->rules['sse'] = ['template' => 'sse/index'];
        });
    }
}