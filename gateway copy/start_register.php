<?php
use Workerman\Worker;
use GatewayWorker\Register;

require_once __DIR__ . '/../vendor/autoload.php';

// 初始化 Register 服务
$register = new Register('text://0.0.0.0:1236');

// 运行所有 Worker
Worker::runAll();