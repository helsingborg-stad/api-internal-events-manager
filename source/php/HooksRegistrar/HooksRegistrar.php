<?php

namespace InternalEventsManager\HooksRegistrar;

use InternalEventsManager\HooksRegistrar\Hookable;

class HooksRegistrar implements HooksRegistrarInterface
{
    public function register(Hookable $object): HooksRegistrarInterface
    {
        $object->addHooks();

        return $this;
    }
}
