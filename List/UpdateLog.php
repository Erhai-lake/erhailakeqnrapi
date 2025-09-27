<?php
// 关闭错误报告
error_reporting(0);
// 引入授权文件
require "../Authorization.php";
// 设置跨域访问控制
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// 初始化变量
$Through = true;
$Response['code'] = 0;
$Response['message'] = '';

// 执行验证逻辑
$Main = Authorization($_SERVER['REQUEST_METHOD'], 'GET', $_SERVER['HTTP_AUTHORIZATION'], true);
if (!$Main) {
    $Response['code'] = 1;
    $Response['message'] = '非法请求!';
    $Through = false;
}

if ($Through) {
    $Id = isset($_GET['id']) ? $_GET['id'] : 1;
    $Json =json_decode(file_get_contents('../UpdateLog.json'), true);
    $Response['data'] = $Json[count($Json) - $Id];
    $Response['Total'] = count($Json);
}

header('Content-Type: application/json');
echo json_encode($Response);
