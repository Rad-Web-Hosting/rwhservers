<?php

namespace RWH\ProductsReseller\Server\rwhservers\Core\Queue\Models;

use RWH\ProductsReseller\Server\rwhservers\Core\Models\ExtendedEloquentModel;

/**
 * Class Job
 * @package RWH\ProductsReseller\Server\rwhservers\Core\Job\Models
 * @property $job job id
 * @property $jobId
 * @property $id
 * @property $date -
 * @property $message -
 * @property $type
 * @property $additional - serialized
 */
class JobLog extends ExtendedEloquentModel
{
    /**
     * @var string
     */
    protected $table = 'JobLog';

    public function job()
    {
        return $this->hasOne(Job::class, 'job_id');
    }
}