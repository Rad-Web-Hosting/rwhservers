<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\UI\ResponseTemplates;

use \RWH\ProductsReseller\Server\rwhservers\Core\UI\Interfaces\ResponseInterface;

/**
 * Ajax Raw Data Json Response
 */
class RawDataJsonResponse extends Response implements ResponseInterface
{
    protected $dataType = 'rawData';
}
