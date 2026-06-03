<?php

namespace RWH\ProductsReseller\Server\rwhservers\Submodules\CpanelExtended;

use RWH\ProductsReseller\Server\rwhservers\Submodules\Cpanel\Cpanel;


class CpanelExtended extends Cpanel
{
    public function __call(string $name, array $arguments)
    {
        return sprintf('Method %s does not exist', $name);
    }
}
