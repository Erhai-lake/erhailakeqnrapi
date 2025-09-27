<?php
error_reporting(0);

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$Through = true;
$Response['code'] = 0;
$Response['message'] = '';

$file = $_FILES['image'];

$targetDir = 'assets/images/';
$fileName = basename($file['name']);
$targetFile = $targetDir . $fileName;

$counter = 1;
while (file_exists($targetFile)) {
    $fileName = pathinfo($file['name'], PATHINFO_FILENAME) . '_' . $counter . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
    $targetFile = $targetDir . $fileName;
    $counter++;
}

if (move_uploaded_file($file['tmp_name'], $targetFile)) {
    $Host = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/";
    $Response['data'] =  $Host . $targetFile;
} else {
    $Response['code'] = 1;
    $Response['message'] = '图片上传失败';
}

header('Content-Type: application/json');
echo json_encode($Response);
