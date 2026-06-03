<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\AppControllers;

use RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Instances\AddonController;
use RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Interfaces\AppController;
use RWH\ProductsReseller\Server\rwhservers\Core\Traits\AppParams;

class Addon extends \RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\AppController implements AppController
{
    use AppParams;

    public function getControllerInstanceClass($callerName, $params)
    {
        $functionName = str_replace($this->getModuleName() . '_', '', $callerName);
        $coreAddon    = '\RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Instances\Addon\\' . ucfirst($functionName);

        if (class_exists($coreAddon) && is_subclass_of($coreAddon, AddonController::class))
        {
            return $coreAddon;
        }

        $appAddon = '\RWH\ProductsReseller\Server\rwhservers\App\Http\Actions\\' . ucfirst($functionName);

        if (class_exists($appAddon) && is_subclass_of($appAddon, AddonController::class))
        {
            return $appAddon;
        }

        return null;
    }

    public function getModuleName()
    {
        return $this->getAppParam('systemName');
    }
}
