<?php

namespace InternalEventsManager\HooksRegistrar;

use InternalEventsManager\HooksRegistrar\Hookable;

interface HooksRegistrarInterface
{
    public function register(Hookable $object): HooksRegistrarInterface;
}
