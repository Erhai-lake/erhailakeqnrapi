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

if (!isset($_GET['name']) || empty($_GET['name'])) {
    $Response['code'] = 2;
    $Response['message'] = '缺少参数 name';
    $Through = false;
}

// 执行验证逻辑
$Main = Authorization($_SERVER['REQUEST_METHOD'], 'GET', $_SERVER['HTTP_AUTHORIZATION'], true);
if (!$Main) {
    $Response['code'] = 1;
    $Response['message'] = '非法请求!';
    $Through = false;
}

// 如果请求合法
if ($Through) {
    $Conn = new mysqli('localhost', 'root', 'aaa070826aaa', 'ErhaiLakeQnr');
    if ($Conn->connect_error) {
        // 连接失败
        $Response['code'] = 3;
        $Response['message'] = $Conn->connect_error;
    } else {
        $Name = $_GET['name'];
        $Sql = "SELECT * FROM `groups` WHERE `name` = '$Name'";
        $Result = $Conn->query($Sql);
        if ($Result->num_rows > 0) {
            $Response['code'] = 4;
            $Response['message'] = '用户组: ' . $Name . ' 已存在';
        } else {
            $Sql = "INSERT INTO `groups` (`name`) VALUES ('$Name')";
            if ($Conn->query($Sql) === TRUE) {
                $Response['data'] = '用户组创建成功';
            } else {
                $Response['code'] = 5;
                $Response['message'] = '用户组创建失败: ' . $Conn->error;
            }
        }
    }
    // 关闭数据库连接
    $Conn->close();
}

// 返回 JSON 格式数据
header('Content-Type: application/json');
echo json_encode($Response);
