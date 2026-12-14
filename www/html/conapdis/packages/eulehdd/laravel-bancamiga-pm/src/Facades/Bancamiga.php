<?php

namespace Eulehdd\Bancamiga\Facades;

use Illuminate\Support\Facades\Facade;

class Bancamiga extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'bancamiga';
    }
}
