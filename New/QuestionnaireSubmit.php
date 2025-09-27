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

if (!isset($_GET['content']) || empty($_GET['content'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 content';
    $Through = false;
}

if (!isset($_GET['submissiontime']) || empty($_GET['submissiontime'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 submissiontime';
    $Through = false;
}

if (!isset($_GET['startingtime']) || empty($_GET['startingtime'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 startingtime';
    $Through = false;
}

if (!isset($_GET['groups']) || empty($_GET['groups'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 groups';
    $Through = false;
}

if (!isset($_GET['users']) || empty($_GET['users'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 users';
    $Through = false;
}

if (!isset($_GET['questionnaireid']) || empty($_GET['questionnaireid'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 questionnaireid';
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
        $Questionnaireid = $_GET['questionnaireid'];
        $Users = $_GET['users'];
        $Groups = $_GET['groups'];
        $Startingtime = $_GET['startingtime'];
        $Submissiontime = $_GET['submissiontime'];
        $Violation = $_GET['violation'];
        $ContentJson = json_decode(urldecode(base64_decode($_GET['content'])), true);
        $Score = 0;
        $Errorid = array();
        $ContentSQLItem;
        // 通过试卷ID获取题库ID
        $Sql = "SELECT * FROM `questionnaire` WHERE `id` = '$Questionnaireid'";
        $Result = $Conn->query($Sql);
        $Questionbankid = '';
        while ($Row = $Result->fetch_assoc()) {
            $Questionbankid = $Row['questionbank'];
        }
        // 通过题库ID获取试卷题目ID
        $Sql = "SELECT * FROM `questionbank` WHERE `id` = '$Questionbankid'";
        $Result = $Conn->query($Sql);
        $Topiclist = array();
        while ($Row = $Result->fetch_assoc()) {
            $Topiclist = explode(',', $Row['qnr']);
        }
        // 循环通过题目ID获取题目信息,其他操作
        foreach ($Topiclist as $ID) {
            $Sql = "SELECT * FROM `topic` WHERE `id` = '$ID'";
            $Result = $Conn->query($Sql);
            while ($Row = $Result->fetch_assoc()) {
                $Input1 = array();
                $Input2 = array();
                if ($Row['type'] == '填空题') {
                    $Input1 = explode('||', $ContentJson[$ID]);
                    $Input2 = explode('||', $Row['answer']);
                } else {
                    $Input1 = explode(',', $ContentJson[$ID]);
                    $Input2 = explode(',', $Row['answer']);
                }
                sort($Input1);
                sort($Input2);
                if ($Row['ai'] == '1') {
                    if (isset($ContentJson[$ID]) || !empty($ContentJson[$ID])) {
                        if ($Input1 == $Input2) {
                            $Score += $Row['score'];
                            $State = '正确';
                        } else {
                            $Errorid[] = $ID;
                            $State = '错误';
                        }
                    } else {
                        $Errorid[] = $ID;
                        $State = '错误';
                    }
                }else{
                    $State = '人工';
                }
                $ContentSQLItem[$ID] = array(
                    "answer" => $Input1,
                    "state" => $State
                );
            }
        }
        $Erroridlist = implode(',', $Errorid);
        $contentSQL = json_encode($ContentSQLItem, JSON_UNESCAPED_UNICODE);
        $Sql = "SELECT * FROM `storage` WHERE `users` = '$Users'";
        $Result = $Conn->query($Sql);
        if ($Result->num_rows > 0) {
            $Response['code'] = 2;
            $Response['message'] = '禁止重复提交!';
        } else {
            $Sql = "INSERT INTO `storage` (`questionnaireid`, `users`, `groups`, `startingtime`, `submissiontime`, `violation`, `content`, `score`, `errorid`) VALUES ('$Questionnaireid', '$Users', '$Groups', '$Startingtime', '$Submissiontime', '$Violation', '$contentSQL', '$Score', '$Erroridlist')";
            if ($Conn->query($Sql) === TRUE) {
                $Sql = "UPDATE `questionnaire` SET `Num` = Num + 1 WHERE `id` = $Questionnaireid";
                if ($Conn->query($Sql) === TRUE) {
                    $Response['data'] = '提交成功';
                } else {
                    $Response['code'] = 4;
                    $Response['message'] = '提交失败: ' . $Conn->error;
                }
            } else {
                $Response['code'] = 3;
                $Response['message'] = '提交失败: ' . $Conn->error;
            }
        }
    }
    // 关闭数据库连接
    $Conn->close();
}

// 返回 JSON 格式数据
header('Content-Type: application/json');
echo json_encode($Response);
