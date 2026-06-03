<?php

use RWH\ProductsReseller\Server\rwhservers\Core\Models\Whmcs\Hosting;
use WHMCS\View\Menu\Item as MenuItem;
use function RWH\ProductsReseller\Server\rwhservers\Core\Helper\sl;

$hookManager->register(
    function (MenuItem $primarySidebar)
    {
        $request = sl('request');
        $repo = new \RWH\ProductsReseller\Server\rwhservers\Core\Models\ProductSettings\Repository();
        if(!$request->get('id'))
        {
            return;
        }
        $pid = Hosting::find($request->get('id'))->packageid;
        if(!\RWH\ProductsReseller\Server\rwhservers\App\Helpers\ResellerModuleChecker::isProperProduct($pid))
        {
            return;
        }

        $productType = $repo->getProductSettings($pid)['resellerProductType'];
        $actions = $primarySidebar->getChild('Service Details Actions');
        if(!$actions)
        {
            return;
        }


        foreach ($actions->getChildren() as $action)
        {
            $action->setLabel(\RWH\ProductsReseller\Server\rwhservers\Core\Helper\sl('lang')->T($productType, $action->getLabel()));
            $action->setIcon('');
        }
    },
    100
);



