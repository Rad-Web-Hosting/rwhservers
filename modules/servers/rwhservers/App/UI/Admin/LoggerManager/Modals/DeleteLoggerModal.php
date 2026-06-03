<?php

namespace RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\LoggerManager\Modals;

use RWH\ProductsReseller\Server\rwhservers\Core\UI\Interfaces\AdminArea;
use \RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Modals\BaseModal;

use \RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\LoggerManager\Forms\DeleteLoggerForm;

/**
 * DOE DeleteLabelModal controler
 *
 * @author Sławomir Miśkowicz <slawomir@modulesgarden.com>
 */
class DeleteLoggerModal extends BaseModal implements AdminArea
{
    protected $id = 'deleteLoggerModal';
    protected $name = 'deleteLoggerModal';
    protected $title = 'deleteLoggerModal';

    public function initContent()
    {
        $deleteLabelForm = new DeleteLoggerForm();

        $this->replaceSubmitButtonClasses(['btn btn--danger submitForm']);

        $this->addForm($deleteLabelForm);
    }
}
