<?php

namespace RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\ProductConfig\Sections;

use RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\ProductConfig\Fields\Blueprint;
use RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\ProductConfig\Fields\Bundles;
use RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\ProductConfig\Fields\Platform;
use RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\ProductConfig\Fields\Region;
use RWH\ProductsReseller\Server\rwhservers\App\UI\Admin\ProductConfig\Fields\Zone;
use RWH\ProductsReseller\Server\rwhservers\Core\UI\Interfaces\AdminArea;
use RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Forms\Fields\Number;
use RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Forms\Fields\Switcher;
use RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Forms\Fields\Text;
use RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Forms\Fields\Textarea;
use RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Forms\Sections\BoxSection;
use RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Forms\Sections\HalfPageSection;
use RWH\ProductsReseller\Server\rwhservers\Core\UI\Widget\Forms\Sections\SectionLuRow;


class ClientAreaFeatures extends BoxSection implements AdminArea
{
    protected $id = 'clientAreaFeatures';
    protected $name = 'clientAreaFeatures';
    protected $title = 'clientAreaFeaturesTitle';

    public function initContent()
    {
        $logApiRequests = new Switcher('clientAreaHistory');
        $logApiRequests->addGroupName('mgpci');
        $this->addField($logApiRequests);

        $logApiRequests = new Switcher('clientAreaMetric');
        $logApiRequests->addGroupName('mgpci');
        $this->addField($logApiRequests);

        $logApiRequests = new Switcher('clientAreaShowDisk');
        $logApiRequests->addGroupName('mgpci');
        $this->addField($logApiRequests);

        $enableSnapshots = new Switcher('clientAreasnapshots');
        $enableSnapshots->addGroupName('mgpci');
        $this->addField($enableSnapshots);

        $enableFirwall = new Switcher('clientAreafirewall');
        $enableFirwall->addGroupName('mgpci');
        $this->addField($enableFirwall);

        $enableServiceActionsStart = new Switcher('clientAreaServiceActionsStart');
        $enableServiceActionsStart->addGroupName('mgpci');

        $enableServiceActionsStop = new Switcher('clientAreaServiceActionsStop');
        $enableServiceActionsStop->addGroupName('mgpci');

        $enableServiceActionsReboot = new Switcher('clientAreaServiceActionsReboot');
        $enableServiceActionsReboot->addGroupName('mgpci');

        $enableServiceActionsConnectionDetails = new Switcher('clientAreaServiceActionsConnectionDetails');
        $enableServiceActionsConnectionDetails->addGroupName('mgpci');

        $row = new SectionLuRow('igRow');
        $row->setMainContainer($this->mainContainer);

        $hps = new HalfPageSection('hps');
        $hps->setMainContainer($this->mainContainer);
        $hps->addField($enableServiceActionsStart);
        $hps->addField($enableServiceActionsStop);
        $hps->addField($enableServiceActionsReboot);
        $hps->addField($enableServiceActionsConnectionDetails);

        $row->addSection($hps);
        $this->addSection($hps);
    }
}
