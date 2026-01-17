<?php
namespace Applications\AIGame;

use GatewayWorker\Lib\Gateway;

class Events
{
    // 当客户端连接时触发
    public static function onConnect($client_id)
    {
        echo "Client $client_id connected\n";
        
        // 向当前客户端发送欢迎消息
        Gateway::sendToClient($client_id, json_encode([
            'type' => 'welcome',
            'message' => "Welcome client {$client_id}"
        ]));
    }
    
    // 当客户端发送消息时触发
    public static function onMessage($client_id, $message)
    {
        // 向所有人发送
        Gateway::sendToAll(json_encode([
            'type' => 'message',
            'client_id' => $client_id,
            'message' => $message
        ]));
    }
    
    // 当客户端断开连接时触发
    public static function onClose($client_id)
    {
        echo "Client $client_id disconnected\n";
        
        // 向所有人发送
        Gateway::sendToAll(json_encode([
            'type' => 'logout',
            'client_id' => $client_id,
            'message' => "Client {$client_id} logout"
        ]));
    }
}
