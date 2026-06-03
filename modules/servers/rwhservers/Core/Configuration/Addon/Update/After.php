<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\Configuration\Addon\Update;

use RWH\ProductsReseller\Server\rwhservers\Core\Configuration\Addon\AbstractAfter;

/**
 * runs after module update actions
 *
 * @author Rafał Ossowski <rafal.os@modulesgarden.com>
 */
class After extends AbstractAfter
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
