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

// 如果请求合法
if ($Through) {
    $Conn = new mysqli('localhost', 'root', 'aaa070826aaa', 'ErhaiLakeQnr');
    if ($Conn->connect_error) {
        // 连接失败
        $Response['code'] = 2;
        $Response['message'] = $Conn->connect_error;
    } else {
        $QuestionnaireSql = "SELECT COUNT(*) AS total FROM questionnaire";
        $QuestionnaireResult = $Conn->query($QuestionnaireSql);
        $QuestionnaireCount = $QuestionnaireResult->fetch_assoc()['total'];
        $QuestionbankSql = "SELECT COUNT(*) AS total FROM questionbank";
        $QuestionbankResult = $Conn->query($QuestionbankSql);
        $QuestionbankCount = $QuestionbankResult->fetch_assoc()['total'];
        $Response['data'] = array(
            'questionnaire' => $QuestionnaireCount,
            'questionbank' => $QuestionbankCount
        );
    }
    // 关闭数据库连接
    $Conn->close();
}

// 返回 JSON 格式数据
header('Content-Type: application/json');
echo json_encode($Response);
