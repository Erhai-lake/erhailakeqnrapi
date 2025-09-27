<?php
// 关闭错误报告
error_reporting(0);
// 引入授权文件
require "../Authorization.php";
// 引入库文件
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
// 设置跨域访问控制
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: *');
header('Access-Control-Allow-Headers: Content-Type');

// 初始化变量
$Through = true;
$Response['code'] = 0;
$Response['message'] = '';

if ($Through) {
    $Conn = new mysqli('localhost', 'root', 'aaa070826aaa', 'ErhaiLakeQnr');
    if ($Conn->connect_error) {
        // 连接失败
        $Response['code'] = 2;
        $Response['message'] = $Conn->connect_error;
    } else {
        $File = $_FILES['file']['tmp_name'];
        $Spreadsheet = IOFactory::load($File);
        $Worksheet = $Spreadsheet->getActiveSheet();
        $MaxRow = $Worksheet->getHighestRow();
        $MaxCol = $Worksheet->getHighestColumn();
        $I = 0;
        for ($Row = 1; $Row <= $MaxRow; $Row++) {
            $Groups = $Worksheet->getCell('A' . $Row)->getValue();
            $Name = $Worksheet->getCell('B' . $Row)->getValue();
            $Password = $Worksheet->getCell('C' . $Row)->getValue();
            $CheckGroupSql = "SELECT * FROM `groups` WHERE `name` = '$Groups'";
            $CheckGroupResult = $Conn->query($CheckGroupSql);
            if ($CheckGroupResult->num_rows === 0) {
                $CreateGroupSql = "INSERT INTO `groups` (`name`) VALUES ('$Groups')";
                $Conn->query($CreateGroupSql);
            }
            $CheckSql = "SELECT * FROM `users` WHERE `name` = '$Name'";
            $CheckResult = $Conn->query($CheckSql);
            if ($CheckResult->num_rows > 0) {
                $I++;
                $Response['data'] = '用户创建成功,用户冲突数量:' . $I;
                continue;
            }
            $InsertSql = "INSERT INTO `users` (`name`, `password`, `groups`) VALUES ('$Name', '$Password', '$Groups')";
            if ($Conn->query($InsertSql) === TRUE) {
                $Response['data'] = '用户创建成功,用户冲突数量:' . $I;
            } else {
                $Response['code'] = 3;
                $Response['message'] = '用户创建失败: ' . $Conn->error;
            }
        }
    }
    // 关闭数据库连接
    $Conn->close();
}

// 返回 JSON 格式数据
header('Content-Type: application/json');
echo json_encode($Response);
