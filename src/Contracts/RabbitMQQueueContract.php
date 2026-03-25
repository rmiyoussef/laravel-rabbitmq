<?php

namespace RmiYoussef\LaravelRabbitMQ\Contracts;

use PhpAmqpLib\Connection\AbstractConnection;
use RmiYoussef\LaravelRabbitMQ\Queue\QueueConfig;
use RmiYoussef\LaravelRabbitMQ\Queue\RabbitMQQueue;

interface RabbitMQQueueContract
{
    public function __construct(QueueConfig $config);

    public function setConnection(AbstractConnection $connection): RabbitMQQueue;
}
