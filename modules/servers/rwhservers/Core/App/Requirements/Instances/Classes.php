<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\App\Requirements\Instances;

use RWH\ProductsReseller\Server\rwhservers\Core\App\Requirements\RequirementsList;
use RWH\ProductsReseller\Server\rwhservers\Core\App\Requirements\RequirementInterface;

/**
 * Description of Classes
 *
 * @author INBSX-37H
 */
abstract class Classes extends RequirementsList implements RequirementInterface
{
    const CLASS_NAME = 'className';

    final public function getHandler()
    {
        return \RWH\ProductsReseller\Server\rwhservers\Core\App\Requirements\Handlers\Classes::class;
    }
}
