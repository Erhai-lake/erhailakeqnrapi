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

if (!isset($_GET['questionnaireid']) || empty($_GET['questionnaireid'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 questionnaireid';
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
        // 获取页码和每页数量
        $Page = isset($_GET['page']) ? $_GET['page'] : 1;
        $PageSize = isset($_GET['pagesize']) ? $_GET['pagesize'] : 10;
        // 获取问卷ID
        $Questionnaireid = $_GET['questionnaireid'];
        // 获取名称
        $Users = $_GET['name'];
        // 获取用户组
        $Group = $_GET['group'][0];
        // 计算偏移量
        $Offset = ($Page - 1) * $PageSize;
        // 构建查询语句
        $SQL = "SELECT * FROM `storage`";
        // 如果名称不为空，添加条件
        if (!empty($Users) && !empty($Group)) {
            $Where = "WHERE FIND_IN_SET('$Group', `groups`) AND `users` LIKE '%$Users%' AND `questionnaireid` = '$Questionnaireid'";
        } elseif (!empty($Users)) {
            $Where = "WHERE `users` LIKE '%$Users%' AND `questionnaireid` = '$Questionnaireid'";
        } elseif (!empty($Group)) {
            $Where = "WHERE FIND_IN_SET('$Group', `groups`) AND `questionnaireid` = '$Questionnaireid'";
        } else {
            $Where = "WHERE `questionnaireid` = '$Questionnaireid'";
        }
        // 构建限制条件
        $Limit = "LIMIT $Offset, $PageSize";
        $Sql = "$SQL $Where $Limit";
        // 执行查询
        $Result = $Conn->query($Sql);
        // 查询总数
        $TotalSQL = "SELECT COUNT(*) AS total FROM `storage`";
        $TotalResult = $Conn->query($TotalSQL);
        $TotalRow = $TotalResult->fetch_assoc();
        $Total = intval($TotalRow['total']);
        // 处理查询结果
        if ($Result->num_rows > 0) {
            $Storages = array();
            while ($Row = $Result->fetch_assoc()) {
                $Storage = array(
                    "id" => $Row["id"],
                    "users" => $Row["users"],
                    "groups" => $Row["groups"],
                    "score" => $Row["score"]
                );
                $Storages[] = $Storage;
            }
            $Response['data'] = $Storages;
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
