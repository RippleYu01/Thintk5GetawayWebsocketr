<?php

namespace Applications\AIGame;

use GatewayWorker\Lib\Gateway;

class Events
{
    // 客户端连接时触发
    public static function onConnect($client_id)
    {
        echo "Client $client_id connected\n";
    }

    // 客户端发送消息时触发
    public static function onMessage($client_id, $message)
    {
        Gateway::sendToClient($client_id, "You said: $message");
    }

    // 客户端断开连接时触发
    public static function onClose($client_id)
    {
        echo "Client $client_id disconnected\n";
    }
}
