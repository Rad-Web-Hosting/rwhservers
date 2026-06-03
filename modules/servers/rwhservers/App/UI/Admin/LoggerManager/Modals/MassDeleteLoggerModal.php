<?php

namespace RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\LoggerManager\Modals;

use RWH\ProductsReseller\Server\rwhservers\Core\UI\Interfaces\AdminArea;
use \RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Modals\BaseModal;

use \RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\LoggerManager\Forms\DeleteLoggerForm;

/**
 * DOE DeleteTldModal controler
 *
 * @author Sławomir Miśkowicz <slawomir@modulesgarden.com>
 */
class MassDeleteLoggerModal extends BaseModal implements AdminArea
{
    protected $id = 'massDeleteLoggerModal';
    protected $name = 'massDeleteLoggerModal';
    protected $title = 'massDeleteLoggerModal';

    public function initContent()
    {
        $this->replaceSubmitButtonClasses(['btn btn--danger submitForm']);

        $this->addForm(new DeleteLoggerForm());
    }
}
