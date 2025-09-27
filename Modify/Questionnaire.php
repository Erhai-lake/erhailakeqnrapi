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

if (!isset($_GET['state']) || empty($_GET['state'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 state';
    $Through = false;
}

if (!isset($_GET['questionbank']) || empty($_GET['questionbank'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 questionbank';
    $Through = false;
}

if (!isset($_GET['groups']) || empty($_GET['groups'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 groups';
    $Through = false;
}

if (!isset($_GET['time']) || empty($_GET['time'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 time';
    $Through = false;
}

if (!isset($_GET['name']) || empty($_GET['name'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 name';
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
        $Name = $_GET['name'];
        $Time = explode(",", $_GET['time']);
        $Groups = $_GET['groups'];
        $Questionbank = $_GET['questionbank'];
        $State = $_GET['state'];
        $Violation = $_GET['violation'];
        $Lock = $_GET['lock'];
        $Sql = "SELECT * FROM `questionnaire` WHERE `id` = '$Id'";
        $Result = $Conn->query($Sql);
        if ($Result->num_rows > 0) {
            while ($Row = $Result->fetch_assoc()) {
                $Sql = "UPDATE `questionnaire` SET `name` = '$Name', `ReleaseTime` = '$Time[0]', `EndTime` = '$Time[1]', `groups` = '$Groups', `questionbank` = '$Questionbank', `state` = '$State', `violation` = '$Violation', `lock` = '$Lock' WHERE `id` = $Id";
                if ($Conn->query($Sql) === TRUE) {
                    $Response['data'] = '信息修改成功';
                } else {
                    $Response['code'] = 4;
                    $Response['message'] = '信息修改失败: ' . $Conn->error;
                }
            }
        } else {
            $Response['code'] = 3;
            $Response['message'] = '问卷: ' . $Id . ' 不存在';
        }
    }
    // 关闭数据库连接
    $Conn->close();
}

// 返回 JSON 格式数据
header('Content-Type: application/json');
echo json_encode($Response);
