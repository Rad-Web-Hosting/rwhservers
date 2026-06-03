<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\UI\ResponseTemplates;

use \RWH\ProductsReseller\Server\rwhservers\Core\UI\Interfaces\ResponseInterface;

/**
 *  Ajax Html Data Response
 */
class HtmlDataJsonResponse extends Response implements ResponseInterface
{
    protected $dataType = 'htmlData';
}
