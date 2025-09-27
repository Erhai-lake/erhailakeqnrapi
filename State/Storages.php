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

if (!isset($_GET['topicid']) || empty($_GET['topicid'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 topicid';
    $Through = false;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 id';
    $Through = false;
}

// 执行验证逻辑
$Main = Authorization($_SERVER['REQUEST_METHOD'], 'GET', $_SERVER['HTTP_AUTHORIZATION'], false);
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
        $Response['code'] = 2;
        $Response['message'] = $Conn->connect_error;
    } else {
        $Id = $_GET['id'];
        $Topicid = $_GET['topicid'];
        // $State = $_GET['state'];
        $Sql = "SELECT * FROM `Topic` WHERE `id` = '$Topicid'";
        $Result = $Conn->query($Sql);
        while ($Row = $Result->fetch_assoc()) {
            $score = $Row['score'];
        }
        $Sql = "SELECT * FROM `storage` WHERE `id` = '$Id'";
        $Result = $Conn->query($Sql);
        while ($Row = $Result->fetch_assoc()) {
            $Json = json_decode($Row['content'], true);
            if ($Json[$Topicid]['state'] == '正确') {
                $Num = $Row['score'] - $score;
                $Json[$Topicid]['state'] = '错误';
            } else {
                $Num = $Row['score'] + $score;
                $Json[$Topicid]['state'] = '正确';
            }
            $Json = json_encode($Json, JSON_UNESCAPED_UNICODE);
            $Sql = "UPDATE `storage` SET `content` = '$Json', `score` = '$Num' WHERE `id` = $Id";
            if ($Conn->query($Sql) === TRUE) {
                $Response['data'] = '状态更新成功';
            } else {
                $Response['code'] = 4;
                $Response['message'] = '状态更新失败: ' . $Conn->error;
            }
        }
    }
    // 关闭数据库连接
    $Conn->close();
}

// 返回 JSON 格式数据
header('Content-Type: application/json');
echo json_encode($Response);
