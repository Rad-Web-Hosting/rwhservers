<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Instances\Addon;

use RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Interfaces\AddonController;
use RWH\ProductsReseller\Server\rwhservers\Core\ServiceLocator;

/**
 * Deactivate module action
 */
class Deactivate extends \RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Instances\AddonController implements AddonController
{

    /**
     * @param array $params
     * @return array
     */
    public function execute($params = [])
    {
        try
        {
            // before
            $return = ServiceLocator::call(\RWH\ProductsReseller\Server\rwhservers\Core\Configuration\Addon\Deactivate\Before::class)->execute($params);

            if (!isset($return['status']))
            {
                $return['status'] = 'success';
            }

            // after
            $return = ServiceLocator::call(\RWH\ProductsReseller\Server\rwhservers\Core\Configuration\Addon\Deactivate\After::class)->execute($return);

            return $return;
        }
        catch (\Exception $exc)
        {
            ServiceLocator::call(\RWH\ProductsReseller\Server\rwhservers\Core\HandlerError\ErrorManager::class)->addError(self::class, $exc->getMessage(), $return);
            return [
                'status'      => 'error',
                'description' => $exc->getMessage()
            ];
        }
    }
}
