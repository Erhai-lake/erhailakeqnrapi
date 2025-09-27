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

if (!isset($_GET['topic']) || empty($_GET['topic'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 topic';
    $Through = false;
}

if (!isset($_GET['score']) || empty($_GET['score'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 score';
    $Through = false;
}

if (!isset($_GET['index']) || empty($_GET['index'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 index';
    $Through = false;
}

if (!isset($_GET['type']) || empty($_GET['type'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 type';
    $Through = false;
}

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
        $Id = $_GET['id'];
        $Type = $_GET['type'];
        $Index = $_GET['index'];
        $Score = $_GET['score'];
        $Topic = urldecode(base64_decode($_GET['topic']));
        $Option = urldecode(base64_decode($_GET['option']));
        $Answer = urldecode(base64_decode($_GET['answer']));
        $Analysis = urldecode(base64_decode($_GET['analysis']));
        $Ai = $_GET['ai'];
        if ($Type === '填空题') {
            $Num = GenerateIndexes(explode("||", $Answer));
            $Sql = "INSERT INTO `topic` (`type`, `index`, `score`, `topic`, `option`, `answer`, `analysis`, `ai`) VALUES ('$Type', '$Index', '$Score', '$Topic', '$Num', '$Answer', '$Analysis', '$Ai')";
        } else {
            $Sql = "INSERT INTO `topic` (`type`, `index`, `score`, `topic`, `option`, `answer`, `analysis`, `ai`) VALUES ('$Type', '$Index', '$Score', '$Topic', '$Option', '$Answer', '$Analysis', '$Ai')";
        }
        if ($Conn->query($Sql) === TRUE) {
            $TopicId = $Conn->insert_id;
            $Sql = "SELECT `qnr` FROM `questionbank` WHERE `id` = '$Id'";
            $Result = $Conn->query($Sql);
            if ($Result->num_rows > 0) {
                $Row = $Result->fetch_assoc();
                $Qnr = $Row['qnr'];
                if (!empty($Qnr)) {
                    $Qnr .= ',' . $TopicId;
                } else {
                    $Qnr = $TopicId;
                }
                $Sql = "UPDATE `questionbank` SET `qnr` = '$Qnr' WHERE `id` = '$Id'";
                if ($Conn->query($Sql) === TRUE) {
                    $Response['data'] = '题目创建成功';
                } else {
                    $Response['code'] = 3;
                    $Response['message'] = '题目创建失败: ' . $Conn->error;
                    $DeleteSql = "DELETE FROM `topic` WHERE `id` = '$TopicId'";
                    $Conn->query($DeleteSql);
                }
            } else {
                $Response['code'] = 4;
                $Response['message'] = '未找到对应的记录';
                $DeleteSql = "DELETE FROM `topic` WHERE `id` = '$TopicId'";
                $Conn->query($DeleteSql);
            }
        } else {
            $Response['code'] = 2;
            $Response['message'] = '题目创建失败: ' . $Conn->error;
        }
    }
    // 关闭数据库连接
    $Conn->close();
}

// 返回 JSON 格式数据
header('Content-Type: application/json');
echo json_encode($Response);

function GenerateIndexes($arr)
{
    $indexes = array_map(function ($key) {
        return $key + 1;
    }, array_keys($arr));
    return implode(',', $indexes);
}
