<?php
use Workerman\Worker;
use GatewayWorker\Gateway;

require_once __DIR__ . '/../vendor/autoload.php';

// gateway 进程
$gateway = new Gateway("websocket://0.0.0.0:8282");

// 设置名称，方便status时查看
$gateway->name = 'AIGame_Gateway';

// 设置进程数，gateway进程数建议与cpu核数相同
$gateway->count = 4;

// 分布式部署时请设置成内网ip（非127.0.0.1）
$gateway->lanIp = '127.0.0.1';

// 内部通讯起始端口，假如$gateway->count=4，起始端口为4000
// 则一般会使用4000 4001 4002 4003 4个端口作为内部通讯端口 
$gateway->startPort = 2300;

// 服务注册地址
$gateway->registerAddress = '127.0.0.1:1236';

// 设置协议
$gateway->protocol = 'Workerman\Protocols\Websocket';

// 设置心跳间隔
$gateway->pingInterval = 10;
$gateway->pingNotResponseLimit = 1;
$gateway->pingData = '{"type":"ping"}';

// 事件处理类
$gateway->eventHandler = 'Applications\AIGame\Events';

// 如果不是在根目录启动，则运行runAll方法
if(!defined('GLOBAL_START'))
{
    Worker::runAll();
}
