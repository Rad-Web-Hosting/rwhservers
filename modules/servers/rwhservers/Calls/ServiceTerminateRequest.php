<?php

namespace RWH\ProductsReseller\Server\rwhservers\Calls;

use RWH\ProductsReseller\Server\rwhservers\Core\Call;

/**
 * Description of CheckAvailability
 *
 * @author inbs
 */
class ServiceTerminateRequest extends Call
{
    public $action = "services/:id/terminate";

    public $type = parent::TYPE_POST;

}