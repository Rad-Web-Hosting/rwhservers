<?php

namespace RWH\ProductsReseller\Server\rwhservers\Calls;

use RWH\ProductsReseller\Server\rwhservers\Core\Call;

/**
 * Description of CheckAvailability
 *
 * @author inbs
 */
class ServiceUnsuspendRequest extends Call
{
    public $action = "services/:id/unsuspend";

    public $type = parent::TYPE_POST;

}