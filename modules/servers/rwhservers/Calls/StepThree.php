<?php


namespace RWH\ProductsReseller\Server\rwhservers\Calls;


use RWH\ProductsReseller\Server\rwhservers\Core\Call;

class StepThree extends Call
{
    public $action = "services/:id/sslStepThree";

    public $type = parent::TYPE_POST;
}