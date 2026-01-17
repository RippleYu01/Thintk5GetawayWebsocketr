<?php
namespace app\index\controller;
use GatewayClient\Gateway;

class Index
{
    public function index()
    {
        return '<style type="text/css">*{ padding: 0; margin: 0; } div{ padding: 4px 48px;} a{color:#2E5CD5;cursor: pointer;text-decoration: none} a:hover{text-decoration:underline; } body{ background: #fff; font-family: "Century Gothic","Microsoft yahei"; color: #333;font-size:18px;} h1{ font-size: 100px; font-weight: normal; margin-bottom: 12px; } p{ line-height: 1.6em; font-size: 42px }</style><div style="padding: 24px 48px;"> <h1>:) 2018新年快乐</h1><p> ThinkPHP V5.1<br/><span style="font-size:30px">12载初心不改（2006-2018） - 你值得信赖的PHP框架</span></p></div><script type="text/javascript" src="https://tajs.qq.com/stats?sId=64890268" charset="UTF-8"></script><script type="text/javascript" src="https://e.topthink.com/Public/static/client.js"></script><think id="eab4b9f840753f8e7"></think>';
    }
    public function hello(){
        return '你好';
    }
    public function __construct()
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type');
        Gateway::$registerAddress = '127.0.0.1:1236';
    }

    // 绑定用户名到client_id
    public function bind()
    {
        $client_id = input('client_id');
        $username = input('username');
        
        // 将用户名存储到session中
        Gateway::updateSession($client_id, ['username' => $username]);
        
        // 广播新用户加入消息
        Gateway::sendToAll(json_encode([
            'type' => 'system',
            'message' => "{$username} 加入了聊天室"
        ]));
        
        return json(['code' => 0, 'msg' => '绑定成功']);
    }

    // 获取在线用户列表
    public function getOnlineUsers()
    {
        $sessions = Gateway::getAllClientSessions();
        $users = [];
        foreach ($sessions as $client_id => $session) {
            if (!empty($session['username'])) {
                $users[] = [
                    'client_id' => $client_id,
                    'username' => $session['username']
                ];
            }
        }
        return json(['code' => 0, 'data' => $users]);
    }

    // 发送私聊消息
    public function sendToUser()
    {
        $to_client_id = input('to_client_id');
        $from_client_id = input('from_client_id');
        $message = input('message');
        
        if (!Gateway::isOnline($to_client_id)) {
            return json(['code' => 1, 'msg' => '对方已离线']);
        }
        
        $from_session = Gateway::getSession($from_client_id);
        Gateway::sendToClient($to_client_id, json_encode([
            'type' => 'private',
            'from_client_id' => $from_client_id,
            'from_username' => isset($from_session['username']) ? $from_session['username'] : '未知用户',
            'message' => $message
        ]));
        
        return json(['code' => 0, 'msg' => '发送成功']);
    }

//    广播
    public function sendMessage()
    {
        // 设置 GatewayWorker 服务的注册地址
//        Gateway::$registerAddress = 'text://127.0.0.1:1236';

        // 向所有客户端发送消息
        Gateway::sendToAll('Hello, this is a message from ThinkPHP 5!');
    }
}