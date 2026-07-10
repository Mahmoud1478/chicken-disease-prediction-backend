<?php

declare(strict_types=1);

namespace Lib\WhatsApp;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Manager;
use Lib\WhatsApp\Contracts\IWhatsAppGate;
use Lib\WhatsApp\Gates\TestingGate;

class WhatsAppManager extends Manager
{
    /**
     * {@inheritDoc}
     */
    public function getDefaultDriver(): string
    {
        return Config::string('app.whatsapp.driver', 'testing');
    }

    /**
     * Create a driver instance.
     */
    public function createTestingDriver(): IWhatsAppGate
    {
        return new TestingGate;
    }
}
