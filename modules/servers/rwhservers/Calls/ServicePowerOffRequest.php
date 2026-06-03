<?php

namespace RWH\ProductsReseller\Server\rwhservers\Calls;

use RWH\ProductsReseller\Server\rwhservers\Core\Call;

/**
 * Description of CheckAvailability
 *
 * @author inbs
 */
class ServicePowerOffRequest extends Call
{
    public $action = "services/:id/powerOff";
    public $type = parent::TYPE_POST;
}
