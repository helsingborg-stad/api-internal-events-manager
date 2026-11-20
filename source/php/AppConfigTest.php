<?php

namespace InternalEventsManager;

use PHPUnit\Framework\TestCase;

class AppConfigTest extends TestCase
{
    public function testGetTextDomain(): void
    {
        $appConfig = new AppConfig();
        static::assertEquals('api-internal-events-manager', $appConfig->getTextDomain());
    }

    public function testGetOfferingPostType(): void
    {
        $appConfig = new AppConfig();
        static::assertEquals('offering', $appConfig->getOfferingPostType());
    }
}
