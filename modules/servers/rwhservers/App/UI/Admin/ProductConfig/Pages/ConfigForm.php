<?php

namespace RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\ProductConfig\Pages;


use RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\ProductConfig\Providers\Config;
use RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\ProductConfig\Sections\First;
use RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\ProductConfig\Sections\ResellerProductConfig;
use RWH\ProductsReseller\Server\rwhservers\Core\UI\Interfaces\AdminArea;
use RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Forms\FormIntegration;

class ConfigForm extends FormIntegration implements AdminArea
{
    protected $id = 'configForm';
    protected $name = 'configForm';
    protected $title = 'configFormTitle';

    public function initContent()
    {
        $provider = new Config();
        $this->setProvider($provider);

        $first = new First();
        $this->addSection($first);

        if ($this->isProductChosen($provider))
        {
            $resellerProductConfig = new ResellerProductConfig();
            $this->addSection($resellerProductConfig);
        }

        $this->loadDataToForm();
    }

    protected function isProductChosen(Config $provider)
    {
        $provider->reload();
        return !empty($provider->getProductSettings()['resellerProduct'])
               && !empty($provider->getActionsForResellerProduct());
    }

}
