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
        $Ids = explode(',', $_GET['id']);
        foreach ($Ids as $Id) {
            $Sql = "SELECT * FROM `questionbank` WHERE `id` = '$Id'";
            $Result = $Conn->query($Sql);
            if ($Result->num_rows > 0) {
                while ($Row = $Result->fetch_assoc()) {
                    $Qnr = $Row['qnr'];
                    $QnrArray = explode(',', $Qnr);
                    foreach ($QnrArray as $QuestionId) {
                        $DeleteTopicSql = "DELETE FROM `topic` WHERE `id` = '$QuestionId'";
                        if ($Conn->query($DeleteTopicSql) !== TRUE) {
                            $Response['code'] = 5;
                            $Response['message'] = $Conn->error;
                            break;
                        }
                    }
                    $DeleteQuestionbankSql = "DELETE FROM `questionbank` WHERE `id` = '$Id'";
                    if ($Conn->query($DeleteQuestionbankSql) === TRUE) {
                        $Response['data'] = '题库删除成功';
                    } else {
                        $Response['code'] = 4;
                        $Response['message'] = $Conn->error;
                    }
                }
            } else {
                $Response['code'] = 3;
                $Response['message'] = 'ID: ' . $Id . ' 的题库不存在';
            }
        }
    }
    // 关闭数据库连接
    $Conn->close();
}

// 返回 JSON 格式数据
header('Content-Type: application/json');
echo json_encode($Response);
