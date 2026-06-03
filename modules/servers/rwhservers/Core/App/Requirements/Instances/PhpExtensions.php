<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\App\Requirements\Instances;

use RWH\ProductsReseller\Server\rwhservers\Core\App\Requirements\RequirementsList;
use RWH\ProductsReseller\Server\rwhservers\Core\App\Requirements\RequirementInterface;

/**
 * Description of PhpExtensions
 *
 * @author INBSX-37H
 */
abstract class PhpExtensions extends RequirementsList implements RequirementInterface
{
    const EXTENSION_NAME = 'extensionName';

    final public function getHandler()
    {
        return \RWH\ProductsReseller\Server\rwhservers\Core\App\Requirements\Handlers\PhpExtensions::class;
    }
}
