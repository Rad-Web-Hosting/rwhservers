<?php

namespace RWH\ProductsReseller\Server\rwhservers\Calls;

use RWH\ProductsReseller\Server\rwhservers\Core\Call;

/**
 * Description of CheckAvailability
 *
 * @author inbs
 */
class ReissueLicense extends Call
{
    public $action = "services/:id/reissue";

    public $type = parent::TYPE_POST;

}