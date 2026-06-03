<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Instances\Http;

use RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Interfaces\ClientArea;
use RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Instances\HttpController;
use RWH\ProductsReseller\Server\rwhservers\Core\Hook\InternalHooksWrapper;

class ClientPageController extends HttpController implements ClientArea
{
    public function execute($params = null)
    {
        //run hook before client area page is loaded
        $hookWrapper = new InternalHooksWrapper();
        $newParams   = $hookWrapper->runInternalHook('PreClientAreaPageLoad', $params);
        if ($newParams && is_array($newParams))
        {
            $params = $newParams;
        }

        return parent::execute($params);
    }
}
