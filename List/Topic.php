<?php
// 关闭错误报告
// error_reporting(0);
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
        // 构建查询语句
        $Sql = "SELECT * FROM `questionbank` WHERE `id` = '$Id'";
        // 执行查询
        $Result = $Conn->query($Sql);
        if ($Result->num_rows > 0) {
            while ($Row = $Result->fetch_assoc()) {
                // 获取页码和每页数量
                $Page = isset($_GET['page']) ? $_GET['page'] : 1;
                $PageSize = isset($_GET['pagesize']) ? $_GET['pagesize'] : 10;
                // 计算偏移量
                $Offset = ($Page - 1) * $PageSize;
                $Ids = explode(',', $Row['qnr']);
                $Topics = array();
                $Counter = 0;
                foreach ($Ids as $Iditem) {
                    if ($Counter >= $Offset && $Counter < $Offset + $PageSize) {
                        $Sql = "SELECT * FROM `topic` WHERE `id` = '$Iditem'";
                        $Result = $Conn->query($Sql);
                        while ($Row = $Result->fetch_assoc()) {
                            $Topic = array(
                                "id" => $Row["id"],
                                "type" => $Row["type"],
                                "index" => $Row["index"],
                                "score" => $Row["score"],
                                "topic" => $Row["topic"],
                                "option" => $Row["option"],
                            );
                            $Topics[] = $Topic;
                        }
                    }
                    $Counter++;
                }
                // 排序
                usort($Topics, function ($a, $b) {
                    return $a["index"] - $b["index"];
                });
            }
        } else {
            // 无数据处理
            $Response['code'] = 3;
            $Response['message'] = '无数据';
        }
        $Response['data'] = $Topics;
        $Response['total'] = count($Ids);
    }
    // 关闭数据库连接
    $Conn->close();
}

// 返回 JSON 格式数据
header('Content-Type: application/json');
echo json_encode($Response);
