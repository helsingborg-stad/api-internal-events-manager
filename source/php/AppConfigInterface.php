<?php

namespace InternalEventsManager;

interface AppConfigInterface
{
    public function getTextDomain(): string;
    public function getOfferingPostType(): string;
}
