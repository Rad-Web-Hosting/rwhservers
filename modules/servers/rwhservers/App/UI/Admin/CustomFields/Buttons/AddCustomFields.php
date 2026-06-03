<?php

namespace RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\CustomFields\Buttons;

use RWH\ProductsReseller\Server\rwhservers\Core\UI\Interfaces\AdminArea;

use RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Buttons\ButtonCreate;
use RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\CustomFields\Modals\AddCustomFields as AddCustomFieldsModal;

class AddCustomFields extends ButtonCreate implements AdminArea
{
    protected $id = 'addCustomFieldsButton';
    protected $name = 'addCustomFieldsButton';
    protected $title = 'addCustomFieldsButtonTitle';

    public function initContent()
    {
        $this->replaceClass('lu-btn--primary', 'lu-btn--success');

        $modal = new AddCustomFieldsModal();
        $this->initLoadModalAction($modal);
    }

}