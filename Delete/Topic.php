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

if (!isset($_GET['questionId']) || empty($_GET['questionId'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 questionId';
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
        $Ids = explode(',', $_GET['id']);
        $QuestionId = $_GET['questionId'];
        foreach ($Ids as $Id) {
            $TopicSql = "SELECT * FROM `topic` WHERE `id` = '$Id'";
            $TopicResult = $Conn->query($TopicSql);
            if ($TopicResult->num_rows > 0) {
                $TopicDeleteSql = "DELETE FROM `topic` WHERE `id` = '$Id'";
                if ($Conn->query($TopicDeleteSql) === TRUE) {
                    $QuestionbankSql = "SELECT * FROM `questionbank` WHERE `id` = '$QuestionId'";
                    $QuestionbankResult = $Conn->query($QuestionbankSql);
                    if ($QuestionbankResult->num_rows > 0) {
                        $Row = $QuestionbankResult->fetch_assoc();
                        $Qnr = $Row['qnr'];
                        $QnrArray = explode(',', $Qnr);
                        $UpdatedQnrArray = array_diff($QnrArray, array($Id));
                        $UpdatedQnr = implode(',', $UpdatedQnrArray);
                        $UpdateQuestionbankSql = "UPDATE `questionbank` SET `qnr` = '$UpdatedQnr' WHERE `id` = '$QuestionId'";
                        if ($Conn->query($UpdateQuestionbankSql) === TRUE) {
                            $Response['data'] = '题目删除成功';
                        } else {
                            $Response['code'] = 4;
                            $Response['message'] = '修改题库: ' . $Id . ' 时出错:' . $Conn->error;
                            break;
                        }
                    } else {
                        $Response['code'] = 5;
                        $Response['message'] = '题库中无记录';
                        break;
                    }
                } else {
                    $Response['code'] = 4;
                    $Response['message'] = '删除题目: ' . $Id . ' 时出错:' . $Conn->error;
                    break;
                }
            } else {
                $Response['code'] = 3;
                $Response['message'] = 'ID: ' . $Id . ' 的题目不存在';
                break;
            }
        }
    }
    // 关闭数据库连接
    $Conn->close();
}

// 返回 JSON 格式数据
header('Content-Type: application/json');
echo json_encode($Response);
