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
        $Conn = new mysqli('localhost', 'root', 'aaa070826aaa', 'ErhaiLakeQnr');
        $Sql = "SELECT * FROM `storage` WHERE `id` = '$Id'";
        $Result = $Conn->query($Sql);
        if ($Result->num_rows > 0) {
            while ($Row = $Result->fetch_assoc()) {
                $questionnaireid = $Row['questionnaireid'];
                $Content = json_decode($Row["content"], true);
                $Errorlist = explode(',', $Row["errorid"]);
                $Response['data'] = array(
                    "name" => $Row["users"],
                    "groups" => $Row["groups"],
                    "startingtime" => $Row["startingtime"],
                    "submissiontime" => $Row["submissiontime"],
                    "violation" => $Row["violation"],
                    "score" => $Row["score"],
                );
            }
            $Response['data']['content'] = $Content;
            foreach ($Response['data']['content'] as $questionNumber => $questionData) {
                $Sql = "SELECT * FROM `topic` WHERE `id` = '$questionNumber'";
                $Result = $Conn->query($Sql);
                while ($Row = $Result->fetch_assoc()) {
                    $Response['data']['content'][$questionNumber]['type'] = $Row['type'];
                    $Response['data']['content'][$questionNumber]['score'] = $Row['score'];
                    $Response['data']['content'][$questionNumber]['topic'] = $Row['topic'];
                    $Option = explode(',', $Row['option']);
                    $Options = array();
                    foreach ($Option as $Item) {
                        if ($Row['type'] != '填空题') {
                            $Option = explode('|:|', $Item);
                        }
                        $Options[] = $Option;
                    }
                    $Response['data']['content'][$questionNumber]['options'] = $Options;
                    if ($Row['type'] != '填空题') {
                        $Answer = explode(',', $Row['answer']);
                    } else {
                        $Answer = explode('||', $Row['answer']);
                    }
                    $Response['data']['content'][$questionNumber]['answer2'] = $Answer;
                    $Response['data']['content'][$questionNumber]['analysis'] = $Row['analysis'];
                }
            }
        } else {
            // 无数据处理
            $Response['code'] = 3;
            $Response['message'] = '无数据';
        }
    }
    // 关闭数据库连接
    $Conn->close();
}

// 返回 JSON 格式数据
header('Content-Type: application/json');
echo json_encode($Response);
