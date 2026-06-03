<?php

namespace RWH\ProductsReseller\Server\rwhservers\Packages\WhmcsService\UI\ConfigurableOption\Buttons;

use RWH\ProductsReseller\Server\rwhservers\Core\UI\Interfaces\AdminArea;

use RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Buttons\ButtonCreate;
use RWH\ProductsReseller\Server\rwhservers\Packages\WhmcsService\UI\ConfigurableOption\Modals\AddOptions as AddOptionModals;

class AddOptions extends ButtonCreate implements AdminArea
{
    protected $id = 'addOptionsButton';
    protected $name = 'addOptionsButton';
    protected $title = 'addOptionButtonsTitle';

    public function initContent()
    {
        $this->replaceClass('lu-btn--primary', 'lu-btn--success');

        $modal = new AddOptionModals();
        $this->initLoadModalAction($modal);
    }

}