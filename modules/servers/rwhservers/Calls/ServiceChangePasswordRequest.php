<?php

namespace RWH\ProductsReseller\Server\rwhservers\Calls;

use RWH\ProductsReseller\Server\rwhservers\Core\Call;

/**
 * Description of CheckAvailability
 *
 * @author inbs
 */
class ServiceChangePasswordRequest extends Call
{
    public $action = "services/:id/changepassword";

    public $type = parent::TYPE_POST;

}