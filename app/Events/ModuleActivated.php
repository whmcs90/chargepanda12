<?php

namespace App\Events;

use App\Models\Module;

class ModuleActivated
{
    public function __construct(public readonly Module $module) {}
}
