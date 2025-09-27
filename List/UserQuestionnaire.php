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

if (!isset($_GET['groups']) || empty($_GET['groups'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 groups';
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
        $Groups = $_GET['groups'];
        $GroupsArray = explode(',', $Groups);
        $Sql = "SELECT * FROM `questionnaire`";
        $Result = $Conn->query($Sql);
        $Questionnaires = array();
        while ($Row = $Result->fetch_assoc()) {
            $Questionnaire = array();
            $dbGroups = explode(',', $Row["groups"]);
            if (array_intersect($GroupsArray, $dbGroups)) {
                if ($Row["state"] == '正常') {
                    $startDateStr = $Row["ReleaseTime"];
                    $endDateStr = $Row["EndTime"];
                    $startDate = DateTime::createFromFormat('D M d Y H:i:s e+', $startDateStr);
                    $endDate = DateTime::createFromFormat('D M d Y H:i:s e+', $endDateStr);
                    $currentDate = new DateTime();
                    if ($currentDate < $startDate) {
                        $Questionnaire = array(
                            'id' => $Row["id"],
                            'name' => $Row["name"],
                            'state' => '未开始',
                        );
                    } elseif ($currentDate > $endDate) {
                        $StateSql = "UPDATE `questionnaire` SET `state` = '过期' WHERE `id` = " . $Row["id"];
                        $Conn->query($StateSql);
                    } else {
                        $Questionnaire = array(
                            'id' => $Row["id"],
                            'name' => $Row["name"],
                            'state' => '正常'
                        );
                    }
                }
            }
            $Questionnaires[] = $Questionnaire;
        }
        $Response['data'] = array_values(array_filter($Questionnaires));
    }
    // 关闭数据库连接
    $Conn->close();
}

// 返回 JSON 格式数据
header('Content-Type: application/json');
echo json_encode($Response);
