<?php

namespace App\Helpers;

abstract class Helper
{
    public function __construct()
    {
        $this->init();
    }

    protected function init() {}
}
