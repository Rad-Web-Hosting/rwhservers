<?php

namespace RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\LoggerManager\Buttons;

use \RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Buttons\ButtonDataTableModalAction;
use \RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\LoggerManager\Modals\DeleteLoggerModal;
use \RWH\ProductsReseller\Server\rwhservers\Core\UI\Interfaces\AdminArea;

/**
 * Description of DeleteLabelModalButton
 *
 * @author Sławomir Miśkowicz <slawomir@modulesgarden.com>
 */
class DeleteLoggerModalButton extends ButtonDataTableModalAction implements AdminArea
{
    protected $id = 'deleteLoggerModalButton';
    protected $name = 'deleteLoggerModalButton';
    protected $title = 'deleteLoggerModalButton';

    public function initContent()
    {
        $this->initLoadModalAction(new DeleteLoggerModal());

        $this->switchToRemoveBtn();
    }
}
