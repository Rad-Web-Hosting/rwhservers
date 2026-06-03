<?php

namespace RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\LoggerManager\Buttons;

use \RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Buttons\ButtonMassActionContextLang;
use \RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\LoggerManager\Modals\MassDeleteLoggerModal;
use \RWH\ProductsReseller\Server\rwhservers\Core\UI\Interfaces\AdminArea;

/**
 * Description of DeleteTldButton
 *
 * @author Sławomir Miśkowicz <slawomir@modulesgarden.com>
 */
class MassDeleteLoggerButton extends ButtonMassActionContextLang implements AdminArea
{
    protected $id = 'massDeleteLoggerButton';
    protected $name = 'massDeleteLoggerButton';
    protected $title = 'massDeleteLoggerButton';

    public function initContent()
    {
        $this->initLoadModalAction(new MassDeleteLoggerModal());
        $this->switchToRemoveBtn();
    }
}
