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
        $Sql = "SELECT * FROM `groups` WHERE `id` = '$Id'";
        $Result = $Conn->query($Sql);
        if ($Result->num_rows > 0) {
            if ($Id === '1' || $Id === '2') {
                $Response['code'] = 5;
                $Response['message'] = '该用户组无法修改信息';
            } else {
                while ($Row = $Result->fetch_assoc()) {
                    $deleteUsersSql = "UPDATE `users` SET `groups` = TRIM(BOTH ',' FROM REPLACE(CONCAT(',', `groups`, ','), ',$Row[name],', ',')) WHERE FIND_IN_SET('$Row[name]', `groups`)";
                    if ($Conn->query($deleteUsersSql) === TRUE) {
                        $updateDefaultGroupSql = "UPDATE `users` SET `groups` = '默认用户组' WHERE `groups` = ''";
                        $Conn->query($updateDefaultGroupSql);
                        $deleteGroupSql = "DELETE FROM `groups` WHERE `id` = '$Id'";
                        if ($Conn->query($deleteGroupSql) === TRUE) {
                            $Response['data'] = '用户组删除成功';
                        } else {
                            $Response['code'] = 4;
                            $Response['message'] = $Conn->error;
                        }
                    } else {
                        $Response['code'] = 5;
                        $Response['message'] = $Conn->error;
                    }
                }
            }
        } else {
            $Response['code'] = 3;
            $Response['message'] = 'ID: ' . $Id . ' 的用户组不存在';
        }
    }
    // 关闭数据库连接
    $Conn->close();
}

// 返回 JSON 格式数据
header('Content-Type: application/json');
echo json_encode($Response);
