<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Instances\Http;

use \RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Interfaces\AdminArea;
use \RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Interfaces\ClientArea;
use \RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Instances\HttpController;

class ErrorPage extends HttpController implements AdminArea, ClientArea
{
    protected $templateName = 'errorPage';

    public function execute($params = null)
    {
        $this->setParams($params);

        $this->parseError();

        return $this->resolveResponse();
    }

    public function resolveResponse()
    {
        if ($this->getRequestValue('ajax') == '1')
        {
            return $this->resolveResponseAjax();
        }

        return $this->responseResolver->setResponse(\RWH\ProductsReseller\Server\rwhservers\Core\Helper\view())
            ->setTemplateName($this->getTemplateName())
            ->setTemplateDir($this->getTemplateDir())
            ->setPageController($this)
            ->resolve();
    }

    public function parseError()
    {
        $err = $this->getParam('mgErrorDetails');
        if (!$err)
        {
            return null;
        }

        if (!($err instanceof \RWH\ProductsReseller\Server\rwhservers\Core\HandlerError\Exceptions\Exception))
        {
            $nErr = new \RWH\ProductsReseller\Server\rwhservers\Core\HandlerError\Exceptions\Exception(null, null, null, $err);

            $this->setParam('mgErrorDetails', $nErr);
        }

        $this->logError();
    }

    public function logError()
    {
        $err = $this->getParam('mgErrorDetails');

        /**
         * \RWH\ProductsReseller\Server\rwhservers\Core\HandlerError\WhmcsLogsHandler
         */
        $logger = \RWH\ProductsReseller\Server\rwhservers\Core\ServiceLocator::call('whmcsLogger');

        $logger->addModuleLogError($err);
    }

    public function resolveResponseAjax()
    {
        $err = $this->getParam('mgErrorDetails');
        if (!$err)
        {
            return null;
        }

        $ajaxData = (new \RWH\ProductsReseller\Server\rwhservers\Core\UI\ResponseTemplates\DataJsonResponse($err->getDetailsToDisplay()))->setStatusError();

        return $this->responseResolver->setResponse($ajaxData->getFormatedResponse())
            ->setTemplateName($this->getTemplateName())
            ->setTemplateDir($this->getTemplateDir())
            ->setPageController($this)
            ->resolve();
    }
}
