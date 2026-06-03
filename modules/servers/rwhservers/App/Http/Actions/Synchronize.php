<?php

namespace RWH\ProductsReseller\Server\rwhservers\App\Http\Actions;

use RWH\ProductsReseller\Server\rwhservers\Calls\ServiceDetailsRequest;
use RWH\ProductsReseller\Server\rwhservers\Core\App\Controllers\Instances\AddonController;
use RWH\ProductsReseller\Server\rwhservers\Core\Cache\Services\DatabaseCache;
use RWH\ProductsReseller\Server\rwhservers\Core\Configuration;
use RWH\ProductsReseller\Server\rwhservers\Core\Facades\Cache;
use RWH\ProductsReseller\Server\rwhservers\Core\HostingCustomField;
use RWH\ProductsReseller\Server\rwhservers\Core\Models\ProductSettings\Repository;
use RWH\ProductsReseller\Server\rwhservers\Helpers\Synchronizer;

/**
 * Class MetaData
 *
 */
class Synchronize extends AddonController
{
    public function execute($params = null)
    {
        try
        {
            $product     = \WHMCS\Product\Product::findOrFail($params['pid']);
            $sid         = $params['serviceid'];
            $resellerPid = (new Repository())->getProductSettings($params['pid'])['resellerProductId'];

            $serviceDetails = $this->getServiceDetails($params);
            $call    = new \RWH\ProductsReseller\Server\rwhservers\Calls\CustomFieldsValuesRequest(
                \RWH\ProductsReseller\Server\rwhservers\Core\Configuration::create($product->toArray()), [
                'pid' => $resellerPid
            ]);
            $result  = $call->process();


            $serviceData = [
                'serviceDetails' => $serviceDetails,
                'customFields' => $result['data']
            ];

            Synchronizer::synchronizeService($sid, $params['pid'], $serviceData);
        }
        catch (\Exception $e)
        {
            return ['error' => 'An error ocurred during synchronization'];
        }

        return 'success';
    }

    protected function getServiceDetails(array $params): array
    {
        $serviceDetails = [];
        $postfields =
            [
                "id" => $params['customfields'][HostingCustomField::SERVICE_ID],
            ];
        Cache::init();
        $cacheKey = DatabaseCache::SERVICE_DETAILS_CACHE_KEY . $postfields['id'];

        $serviceDetails = Cache::get($cacheKey);

        if (!$serviceDetails)
        {
            $call           = new  ServiceDetailsRequest(Configuration::create($params), $postfields);
            $serviceDetails = $call->process();
            Cache::remember($cacheKey, $serviceDetails, 1);
        }

        return $serviceDetails;
    }
}
