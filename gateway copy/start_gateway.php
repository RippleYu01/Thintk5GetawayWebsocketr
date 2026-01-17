<?php
use Workerman\Worker;
use GatewayWorker\Gateway;

require_once __DIR__ . '/../vendor/autoload.php';

// 初始化 Gateway 服务
$gateway = new Gateway("websocket://0.0.0.0:8282");

// 设置进程数
$gateway->count = 4;

// 设置服务注册地址
$gateway->registerAddress = '127.0.0.1:1236';

// 指定事件处理类
$gateway->eventHandler = 'Applications\AIGame\Events';

// 运行所有 Worker
Worker::runAll();
