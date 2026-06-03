<?php

namespace RWH\ProductsReseller\Server\rwhservers\Packages\Provisioning\Config;

use RWH\ProductsReseller\Server\rwhservers\Core\App\Packages\BasePackageConfiguration;
use RWH\ProductsReseller\Server\rwhservers\Core\App\Packages\PackageConfigurationConst;

class PackageConfiguration extends BasePackageConfiguration
{
    const CONFIGURATION =
        [
            PackageConfigurationConst::PACKAGE_NAME => 'Provisioning',
            PackageConfigurationConst::VERSION      => '1.0.0'
        ];
}
