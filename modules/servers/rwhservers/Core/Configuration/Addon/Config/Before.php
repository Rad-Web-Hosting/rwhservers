<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\Configuration\Addon\Config;

use RWH\ProductsReseller\Server\rwhservers\Core\Configuration\Addon\AbstractBefore;

/**
 * Runs before loading module configuration
 *
 * @author Rafał Ossowski <rafal.os@modulesgarden.com>
 */
class Before extends AbstractBefore
{

    /**
     * @param array $params
     * @return array
     */
    public function execute(array $params = [])
    {
        return $params;
    }
}
