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

if (!isset($_GET['id']) || empty($_GET['id'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 id';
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
        $Response['code'] = 2;
        $Response['message'] = $Conn->connect_error;
    } else {
        $Num = 0;
        $Score = 0;
        $Ids = explode(',', $_GET['id']);
        foreach ($Ids as $Id) {
            $Sql = "SELECT * FROM `questionbank` WHERE `id` = '$Id'";
            $Result = $Conn->query($Sql);
            if ($Result->num_rows > 0) {
                while ($Row = $Result->fetch_assoc()) {
                    $Qnr = $Row['qnr'];
                    $QnrArray = explode(',', $Qnr);
                    $Num = $Num + count($QnrArray);
                    foreach ($QnrArray as $QuestionId) {
                        $Sql = "SELECT * FROM `topic` WHERE `id` = '$QuestionId'";
                        $Result = $Conn->query($Sql);
                        if ($Result->num_rows > 0) {
                            while ($Row = $Result->fetch_assoc()) {
                                $Score = $Score + $Row['score'];
                            }
                        } else {
                            $Num = $Num - 1;
                        }
                    }
                }
            } else {
                $Response['code'] = 3;
                $Response['message'] = 'ID: ' . $Id . ' 的题库不存在';
            }
        }
        $Response['data'] = array(
            'num' => $Num,
            'score' => $Score
        );
    }
    // 关闭数据库连接
    $Conn->close();
}

// 返回 JSON 格式数据
header('Content-Type: application/json');
echo json_encode($Response);
