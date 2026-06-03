<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core;

use RWH\ProductsReseller\Server\rwhservers\Core\DependencyInjection\DependencyInjection;

/**
 * Class ServiceLocator
 * @package RWH\ProductsReseller\Server\rwhservers\Core
 * @TODO remove that class //MM
 */
class ServiceLocator extends DependencyInjection
{
    /**
     * @var bool
     * @TODO - move it to different class //MM
     */
    public static $isDebug = false;
}
