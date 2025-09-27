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
    // 连接数据库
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
        $Name = isset($_GET['name']) ? $_GET['name'] : '';
        // 获取用户组
        $Group = isset($_GET['group']) ? $_GET['group'][0] : '';
        // 计算偏移量
        $Offset = ($Page - 1) * $PageSize;
        // 构建查询语句
        $SQL = "SELECT * FROM `users`";
        // 构建 WHERE 子句
        $Where = "";
        if (!empty($Name) && !empty($Group)) {
            $Where = "WHERE FIND_IN_SET('$Group', `groups`) AND `name` LIKE '%$Name%'";
        } elseif (!empty($Name)) {
            $Where = "WHERE `name` LIKE '%$Name%'";
        } elseif (!empty($Group)) {
            $Where = "WHERE FIND_IN_SET('$Group', `groups`)";
        }
        // 构建完整查询语句
        $Sql = "$SQL $Where";

        // 查询符合筛选条件的数据总数
        $TotalSQL = "$SQL $Where";
        $TotalResult = $Conn->query($TotalSQL);
        $Total = $TotalResult->num_rows;

        // 添加 LIMIT 子句
        $Limit = "LIMIT $Offset, $PageSize";
        $Sql = "$Sql $Limit";

        // 执行查询
        $Result = $Conn->query($Sql);

        // 处理查询结果
        if ($Result->num_rows > 0) {
            $Users = array();
            while ($Row = $Result->fetch_assoc()) {
                $User = array(
                    "id" => $Row["id"],
                    "name" => $Row["name"],
                    "password" => $Row["password"],
                    "groups" => $Row["groups"],
                    "state" => $Row["state"]
                );
                $Users[] = $User;
            }
            $Response['data'] = $Users;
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
