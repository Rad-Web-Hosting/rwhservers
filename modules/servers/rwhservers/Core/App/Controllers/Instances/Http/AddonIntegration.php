<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Instances\Http;

use \RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Interfaces\AdminArea;
use \RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Interfaces\ClientArea;
use \RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Instances\HttpController;

class AddonIntegration extends HttpController implements AdminArea, ClientArea
{
    protected $templateName = 'addonIntegration';
    protected $templateDir = null;

    public function execute($response = null)
    {
        $this->loadLangContext();
        $this->setControllerResult($response);

        if (!$this->controllerResult)
        {
            return '';
        }

        return $this->resolveResponse();
    }

    public function resolveResponse()
    {
        if ($this->controllerResult instanceof \RWH\ProductsReseller\Server\rwhservers\Core\Http\Response)
        {
            $this->controllerResult->setForceHtml();
        }

        return $this->responseResolver->setResponse($this->controllerResult)
            ->setTemplateName($this->getTemplateName())
            ->setTemplateDir($this->getTemplateDir())
            ->setPageController($this)
            ->resolve();
    }
}
