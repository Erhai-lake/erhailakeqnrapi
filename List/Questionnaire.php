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
        // 获取页码和每页数量
        $Page = isset($_GET['page']) ? $_GET['page'] : 1;
        $PageSize = isset($_GET['pagesize']) ? $_GET['pagesize'] : 10;
        // 获取名称
        $Name = $_GET['name'];
        // 计算偏移量
        $Offset = ($Page - 1) * $PageSize;
        // 构建查询语句
        $SQL = "SELECT * FROM `questionnaire`";
        // 如果名称不为空，添加条件
        if (!empty($Name)) {
            $Where = "WHERE `name` LIKE '%$Name%'";
        }
        // 构建限制条件
        $Limit = "LIMIT $Offset, $PageSize";
        $Sql = "$SQL $Where $Limit";
        // 执行查询
        $Result = $Conn->query($Sql);
        // 查询总数
        $TotalSQL = "SELECT COUNT(*) AS total FROM `questionnaire`";
        $TotalResult = $Conn->query($TotalSQL);
        $TotalRow = $TotalResult->fetch_assoc();
        $Total = intval($TotalRow['total']);
        // 处理查询结果
        if ($Result->num_rows > 0) {
            $Questionnaires = array();
            while ($Row = $Result->fetch_assoc()) {
                $Questionnaire = array();
                $startDateStr = $Row["ReleaseTime"];
                $endDateStr = $Row["EndTime"];
                $startDate = DateTime::createFromFormat('D M d Y H:i:s e+', $startDateStr);
                $endDate = DateTime::createFromFormat('D M d Y H:i:s e+', $endDateStr);
                $currentDate = new DateTime();
                if ($Row["state"] == '关闭') {
                    $Questionnaire = array(
                        'id' => $Row["id"],
                        'name' => $Row["name"],
                        'state' => '关闭'
                    );
                } else {
                    if ($currentDate < $startDate) {
                        $Questionnaire = array(
                            'id' => $Row["id"],
                            'name' => $Row["name"],
                            'state' => '未开始'
                        );
                    } elseif ($currentDate > $endDate) {
                        $StateSql = "UPDATE `questionnaire` SET `state` = '过期' WHERE `id` = " . $Row["id"];
                        $Conn->query($StateSql);
                        $Questionnaire = array(
                            'id' => $Row["id"],
                            'name' => $Row["name"],
                            'state' => '过期'
                        );
                    } else {
                        $Questionnaire = array(
                            'id' => $Row["id"],
                            'name' => $Row["name"],
                            'state' => '正常'
                        );
                    }
                }
                $Questionnaires[] = $Questionnaire;
            }
            $Response['data'] = $Questionnaires;
            $Response['page'] = $Page;
            $Response['pagesize'] = $PageSize;
            $Response['total'] = $Total;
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
