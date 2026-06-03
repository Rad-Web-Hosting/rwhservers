<?php

namespace RWH\ProductsReseller\Server\rwhservers\Calls;

use RWH\ProductsReseller\Server\rwhservers\Core\Call;

/**
 * Description of CheckAvailability
 *
 * @author inbs
 */
class ServiceGetTemplatesRequest extends Call
{
    public $action = "services/:id/reinstall";

    public $type = parent::TYPE_GET;
}