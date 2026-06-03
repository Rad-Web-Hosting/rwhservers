<?php

namespace RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\CustomFields\Forms;

use RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\CustomFields\Providers\CustomFields;
use RWH\ProductsReseller\Server\rwhservers\Core\Traits\Lang;
use RWH\ProductsReseller\Server\rwhservers\Core\UI\Helpers\AlertTypesConstants;
use RWH\ProductsReseller\Server\rwhservers\Core\UI\Interfaces\AdminArea;
use RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Forms\BaseForm;
use RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Forms\Fields\Switcher;
use RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Forms\FormConstants;

class AddCustomFields extends BaseForm implements AdminArea
{
    use Lang;

    protected $id = 'addCustomFieldsForm';
    protected $name = 'addCustomFieldsForm';
    protected $title = 'addCustomFieldsFormTitle';

    public function initContent()
    {
        $provider = new CustomFields();
        $this->setProvider($provider);

        $this->setFormType(FormConstants::CREATE);

        $this->loadLang();

        $this->addInternalAlert('customFieldsNameInfo', AlertTypesConstants::INFO, AlertTypesConstants::SMALL);

        $customfields = $provider->getCustomFieldsList();
        foreach ($customfields as $customfield)
        {
            $rawName = explode('|', $customfield['fieldname'])[0];
            $index   = preg_replace("/[^A-Za-z0-9 ]/", '', $customfield['fieldname']);
            $field   = new Switcher($index);
            $field->setRawTitle($rawName);
            $field->addGroupName('customFields');
            $field->setDefaultValue('on');
            $this->addField($field);
        }

        $this->loadDataToForm();
    }
}
