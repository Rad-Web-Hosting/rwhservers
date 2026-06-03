<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\Queue;

use RWH\ProductsReseller\Server\rwhservers\Core\Queue\Job\ChildrenTrait;
use RWH\ProductsReseller\Server\rwhservers\Core\Queue\Services\Log;

/**
 * Class Job
 * @package RWH\ProductsReseller\Server\rwhservers\Core\Queue
 */
class Job implements \Illuminate\Contracts\Queue\ShouldQueue
{
    use ChildrenTrait;

    /**
     * @var Models\Job
     */
    protected $model;

    /**
     * @var Services\Log
     */
    protected $log;

    /**
     * Job constructor.
     * @param Models\Job $job
     * @param Log $log
     */
    public function __construct(Models\Job $job, Services\Log $log)
    {
        $this->model = $job;
        $this->log   = $log;
    }

    /**
     *
     */
    public function handle()
    {
        $this->log->info('Override me please!');
    }
}
