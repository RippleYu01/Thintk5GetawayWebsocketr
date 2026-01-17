<?php
use Workerman\Worker;
use GatewayWorker\BusinessWorker;

require_once __DIR__ . '/../vendor/autoload.php';

// bussinessWorker 进程
$worker = new BusinessWorker();

// worker名称
$worker->name = 'AIGame_BusinessWorker';

// bussinessWorker进程数量
$worker->count = 4;

// 服务注册地址
$worker->registerAddress = '127.0.0.1:1236';

// 设置处理业务的类
$worker->eventHandler = 'Applications\AIGame\Events';

// 如果不是在根目录启动，则运行runAll方法
if(!defined('GLOBAL_START'))
{
    Worker::runAll();
}
