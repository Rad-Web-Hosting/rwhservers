<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\Queue\Job;

use function RWH\ProductsReseller\Server\rwhservers\Core\Helper\queue;

/**
 * Trait ChildrenTrait
 * @package RWH\ProductsReseller\Server\rwhservers\Core\Queue\Children
 * @version 1.0.0
 */
trait ChildrenTrait
{
    /**
     * @param $job
     * @param $arguments
     * @param null $relType
     * @param null $relId
     * @param null $customId
     */
    protected function addChildToQueue($job, $arguments, $relType = null, $relId = null, $customId = null)
    {
        queue($job, $arguments, $this->model->id, $relType, $relId, $customId);
    }
}