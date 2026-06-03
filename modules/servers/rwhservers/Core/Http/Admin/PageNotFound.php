<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\Http\Admin;

use RWH\ProductsReseller\Server\rwhservers\Core\Http\AbstractController;

class PageNotFound extends AbstractController
{
    public function index()
    {
        $pageControler = new \RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Http\PageNotFound();

        return $pageControler->execute();
    }
}
