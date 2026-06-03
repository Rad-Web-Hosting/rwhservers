<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Others;

use RWH\ProductsReseller\Server\rwhservers\Core\UI\Builder\BaseContainer;

/**
 * ModuleDescription
 *
 * @author Sławomir Miśkowicz <slawomir@modulesgarden.com>
 */
class ModuleDescription extends BaseContainer
{
    use \RWH\ProductsReseller\Server\rwhservers\Core\UI\Traits\Description;

    protected $name = 'moduleDescription';
    protected $id = 'moduleDescription';
    protected $title = 'moduleDescription';
    protected $class = ['info'];
}
