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
        $Sql = "SELECT * FROM `questionnaire` WHERE `id` = '$Id'";
        $Result = $Conn->query($Sql);
        if ($Result->num_rows > 0) {
            while ($Row = $Result->fetch_assoc()) {
                $startDateStr = $Row["ReleaseTime"];
                $endDateStr = $Row["EndTime"];
                $startDate = DateTime::createFromFormat('D M d Y H:i:s e+', $startDateStr);
                $endDate = DateTime::createFromFormat('D M d Y H:i:s e+', $endDateStr);
                $currentDate = new DateTime();
                if ($currentDate < $startDate) {
                    $Response['data'] = array(
                        'startDate' => $startDate->getTimestamp(),
                        'endDate' => $endDate->getTimestamp(),
                        'violation' => $Row['violation'],
                        'lock' => $Row['lock'],
                        'state' =>  '未开始'
                    );
                } elseif ($currentDate > $endDate) {
                    $Response['data'] = array(
                        'startDate' => $startDate->getTimestamp(),
                        'endDate' => $endDate->getTimestamp(),
                        'violation' => $Row['violation'],
                        'lock' => $Row['lock'],
                        'state' => '过期'
                    );
                } else {
                    $Response['data'] = array(
                        'startDate' => $startDate->getTimestamp(),
                        'endDate' => $endDate->getTimestamp(),
                        'violation' => $Row['violation'],
                        'lock' => $Row['lock'],
                        'state' => '正常'
                    );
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
