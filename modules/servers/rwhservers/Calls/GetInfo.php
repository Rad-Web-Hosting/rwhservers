<?php


namespace RWH\ProductsReseller\Server\rwhservers\Calls;


use RWH\ProductsReseller\Server\rwhservers\Core\Call;

class GetInfo extends Call
{
    public $action = "services/:id/getInfo";

    public $type = parent::TYPE_GET;
}