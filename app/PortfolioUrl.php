<?php

namespace App;

use Illuminate\Support\Facades\Config;

class PortfolioUrl
{
    public static function forRoute(string $name): string
    {
        return rtrim(Config::string('app.url'), '/').route($name, absolute: false);
    }
}
