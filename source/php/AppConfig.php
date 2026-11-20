<?php

namespace InternalEventsManager;

class AppConfig implements AppConfigInterface
{
    public function getTextDomain(): string
    {
        return 'api-internal-events-manager';
    }

    public function getOfferingPostType(): string
    {
        return 'offering';
    }
}
