<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget;

use RWH\ProductsReseller\Server\rwhservers\Core\UI\Builder\BaseContainer;

class HookAdapter extends BaseContainer
{
    protected $name = 'hookAdapter';
    protected $data = [];
    protected $adaptId = '';

    public function adapt()
    {
        return $this->adaptId;
    }
}