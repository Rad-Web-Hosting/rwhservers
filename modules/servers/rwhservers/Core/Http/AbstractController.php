<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\Http;

/**
 * Description of AbstractController
 *
 * @author Rafał Ossowski <rafal.os@modulesgarden.com>
 */
class AbstractController
{
    use \RWH\ProductsReseller\Server\rwhservers\Core\Traits\OutputBuffer;
    use \RWH\ProductsReseller\Server\rwhservers\Core\Traits\IsAdmin;
    use \RWH\ProductsReseller\Server\rwhservers\Core\UI\Traits\RequestObjectHandler;

    public function __construct()
    {
        $this->loadRequestObj();
    }
}
