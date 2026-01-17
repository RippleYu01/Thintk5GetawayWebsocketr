<?php
use GatewayWorker\BusinessWorker;
use Workerman\Worker;

require_once __DIR__ . '/../vendor/autoload.php';

// 初始化 BusinessWorker 服务
$businessWorker = new BusinessWorker();

// 设置业务处理的进程数
$businessWorker->count = 4;

// 设置服务的注册地址
$businessWorker->registerAddress = '127.0.0.1:1236';

$businessWorker->eventHandler = 'Applications\AIGame\Events'; // 例如这样指定

Worker::runAll(); // 启动所有 Worker
