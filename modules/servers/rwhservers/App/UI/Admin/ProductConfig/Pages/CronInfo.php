<?php

namespace RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\ProductConfig\Pages;

use RWH\ProductsReseller\Server\rwhservers\Core\ModuleConstants;
use RWH\ProductsReseller\Server\rwhservers\Core\UI\Interfaces\AdminArea;
use RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Others\InfoWidget;

class CronInfo extends InfoWidget implements AdminArea
{
    protected $id = 'cronInfo';
    protected $name = 'cronInfo';
    protected $title = 'cronInfoTitle';

    public function initContent()
    {
        $cronPath = ModuleConstants::getModuleRootDir() . DIRECTORY_SEPARATOR . 'cron' . DIRECTORY_SEPARATOR . 'cron.php';
        $this->setMessage('php -q ' . $cronPath . ' queue', true);
    }
}
