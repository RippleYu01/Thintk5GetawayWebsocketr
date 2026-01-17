<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006~2018 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------

Route::get('think', function () {
    return 'hello,ThinkPHP5!';
});

//访问规则   http://gateeayworkerwebsocket.cc/index.php/getOnlineUsers

Route::get('sendMessage', 'index/index/sendMessage');
Route::get('index1', 'index/index/index1');
Route::get('test', 'index/index/test');
Route::get('getOnlineUsers', 'index/index/getOnlineUsers');
Route::get('sendToUser', 'index/index/sendToUser');

return [

];
