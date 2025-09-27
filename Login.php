<?php
error_reporting(0);

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: *');
header('Access-Control-Allow-Headers: Content-Type');

$Through = true;
$Response['code'] = 0;
$Response['message'] = '';

if (!isset($_GET['password']) || empty($_GET['password'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 password';
    $Through = false;
}

if (!isset($_GET['name']) || empty($_GET['name'])) {
    $Response['code'] = 1;
    $Response['message'] = '缺少参数 name';
    $Through = false;
}

if ($Through) {
    $Conn = new mysqli('localhost', 'root', 'aaa070826aaa', 'ErhaiLakeQnr');
    if ($Conn->connect_error) {
        $Response['code'] = 1;
        $Response['message'] = $Conn->connect_error;
    } else {
        $name = $_GET['name'];
        $password = $_GET['password'];
        $Sql = "SELECT * FROM `users` WHERE `name` = '$name'";
        $Result = $Conn->query($Sql);
        if ($Result->num_rows > 0) {
            while ($Row = $Result->fetch_assoc()) {
                if ($password == $Row['password']) {
                    if ($Row["state"] == '1') {
                        $Response['data'] = array(
                            "id" => $Row["id"],
                            "groups" => explode(',', $Row["groups"])
                        );
                    } else {
                        $Response['code'] = 5;
                        $Response['message'] = '用户: ' . $name . ' 已禁用';
                    }
                } else {
                    $Response['code'] = 4;
                    $Response['message'] = '用户: ' . $name . ' 的密码错误';
                }
            }
        } else {
            $Response['code'] = 3;
            $Response['message'] = '用户: ' . $name . ' 不存在';
        }
    }
    $Conn->close();
}

header('Content-Type: application/json');
echo json_encode($Response);
