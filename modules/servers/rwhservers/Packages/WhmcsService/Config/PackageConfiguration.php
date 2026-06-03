<?php

namespace RWH\ProductsReseller\Server\rwhservers\Packages\WhmcsService\Config;

use RWH\ProductsReseller\Server\rwhservers\Core\App\Packages\BasePackageConfiguration;
use RWH\ProductsReseller\Server\rwhservers\Core\App\Packages\PackageConfigurationConst;

class PackageConfiguration extends BasePackageConfiguration
{
    const CONFIGURATION =
        [
            PackageConfigurationConst::PACKAGE_NAME => 'WhmcsService',
            PackageConfigurationConst::VERSION      => '1.0.0'
        ];

    public static function getPackageName()
    {
        return self::CONFIGURATION[PackageConfigurationConst::PACKAGE_NAME];
    }
}
