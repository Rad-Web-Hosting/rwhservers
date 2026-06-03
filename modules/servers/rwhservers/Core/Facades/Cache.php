<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\Facades;


use RWH\ProductsReseller\Server\rwhservers\Core\Cache\Services\DatabaseCache;

class Cache extends Facade
{
    protected static $cache = DatabaseCache::class;
}