<?php

namespace RWH\ProductsReseller\Server\rwhservers\Calls;

use RWH\ProductsReseller\Server\rwhservers\Core\Call;

/**
 * Description of CheckAvailability
 *
 * @author inbs
 */
class CustomFieldsValuesRequest extends Call
{
    public $action = "customFieldsValues/:id";

    public $type = parent::TYPE_GET;

    protected function setVariablesInActionString(): void
    {
        $this->action = str_replace([":id"], [$this->params["pid"]], $this->action);
    }
}
