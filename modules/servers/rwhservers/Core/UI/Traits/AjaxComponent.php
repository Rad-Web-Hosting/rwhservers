<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\UI\Traits;

/**
 * Ajax Components related functions
 *
 * @author Sławomir Miśkowicz <slawomir@modulesgarden.com>
 */
trait AjaxComponent
{
    public function isAjaxComponent()
    {
        return $this instanceof \RWH\ProductsReseller\Server\rwhservers\Core\UI\Interfaces\AjaxElementInterface;
    }
}
