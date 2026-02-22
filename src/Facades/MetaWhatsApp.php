<?php

namespace AdvHub\MetaWhatsApp\Facades;

use Illuminate\Support\Facades\Facade;

class MetaWhatsApp extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'meta-whatsapp';
    }
}
