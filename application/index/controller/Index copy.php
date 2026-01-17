<?php
namespace app\index\controller;
use GatewayClient\Gateway;

class Index
{
    public function index1()
    {
//        return '<style type="text/css">*{ padding: 0; margin: 0; } div{ padding: 4px 48px;} a{color:#2E5CD5;cursor: pointer;text-decoration: none} a:hover{text-decoration:underline; } body{ background: #fff; font-family: "Century Gothic","Microsoft yahei"; color: #333;font-size:18px;} h1{ font-size: 100px; font-weight: normal; margin-bottom: 12px; } p{ line-height: 1.6em; font-size: 42px }</style><div style="padding: 24px 48px;"> <h1>:) 2018新年快乐</h1><p> ThinkPHP V5.1<br/><span style="font-size:30px">12载初心不改（2006-2018） - 你值得信赖的PHP框架</span></p></div><script type="text/javascript" src="https://tajs.qq.com/stats?sId=64890268" charset="UTF-8"></script><script type="text/javascript" src="https://e.topthink.com/Public/static/client.js"></script><think id="eab4b9f840753f8e7"></think>';
        return 'hello11,';
    }

    public function hello()
    {
        return 'hello,';
    }

    public function sendMessage()
    {
        // 设置 GatewayWorker 服务的注册地址
        Gateway::$registerAddress = 'text://127.0.0.1:1236';

        // 向所有客户端发送消息
        Gateway::sendToAll('Hello, this is a message from ThinkPHP 5!');
    }

    public function test()
    {
        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>WebSocket测试</title>
        </head>
        <body>
            <div id="messages" style="height:400px; overflow-y:auto; border:1px solid #CCC; margin-bottom:10px; padding:10px;"></div>
            <input type="text" id="messageInput" style="width:300px;" placeholder="请输入消息">
            <button onclick="sendMessage()">发送消息</button>
            
            <script>
                var ws;
                var heartbeatTimer;
                
                function connect() {
                    ws = new WebSocket("ws://127.0.0.1:8282");
                    
                    ws.onopen = function() {
                        appendMessage("系统", "连接成功");
                        // 启动心跳
                        heartbeat();
                    };
                    
                    ws.onmessage = function(e) {
                        var data = JSON.parse(e.data);
                        if(data.type === "ping") {
                            // 收到服务器的心跳包，回应pong消息
                            ws.send(JSON.stringify({type: "pong"}));
                            return;
                        }
                        appendMessage("收到消息", e.data);
                    };
                    
                    ws.onclose = function() {
                        appendMessage("系统", "连接已关闭");
                        clearInterval(heartbeatTimer);
                        // 尝试重连
                        setTimeout(function() {
                            appendMessage("系统", "正在重新连接...");
                            connect();
                        }, 3000);
                    };
                    
                    ws.onerror = function() {
                        appendMessage("系统", "发生错误");
                    };
                }
                
                // 心跳函数
                function heartbeat() {
                    clearInterval(heartbeatTimer);
                    heartbeatTimer = setInterval(function() {
                        if(ws.readyState === WebSocket.OPEN) {
                            ws.send(JSON.stringify({type: "ping"}));
                        }
                    }, 25000); // 每25秒发送一次心跳
                }
                
                window.onload = function() {
                    connect();
                };
                
                // 发送消息
                function sendMessage() {
                    var input = document.getElementById("messageInput");
                    var message = input.value;
                    if(message) {
                        ws.send(message);
                        appendMessage("我", message);
                        input.value = "";
                    }
                }
                
                // 显示消息
                function appendMessage(sender, message) {
                    var messages = document.getElementById("messages");
                    var time = new Date().toLocaleTimeString();
                    messages.innerHTML += "<p>[" + time + "] " + sender + ": " + message + "</p>";
                    messages.scrollTop = messages.scrollHeight;
                }
            </script>
        </body>
        </html>
        ';
    }
}
