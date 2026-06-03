<?php

namespace RWH\ProductsReseller\Server\rwhservers\App\Http\Actions;

use RWH\ProductsReseller\Server\rwhservers\Calls;
use RWH\ProductsReseller\Server\rwhservers\Core\Configuration;
use RWH\ProductsReseller\Server\rwhservers\Core\HostingCustomField;

class UnsuspendAccount implements AbstractAction
{
    protected $params;

    public function __construct($params)
    {
        $this->params = $params;
    }

    /**
     * @return string
     * @throws \Exception
     */
    public function process()
    {
        $postfields =
            [
                "id" => $this->params['customfields'][HostingCustomField::SERVICE_ID],
            ];
        $call       = new  Calls\ServiceUnsuspendRequest(Configuration::create($this->params), $postfields);
        $result     = $call->process();
        return $result['error'] ?: 'success';
    }
}