<?php
header("Access-Control-Allow-Origin: *");
header('Content-Type: application/json');
$dir = __DIR__.'/users';
$files = glob($dir.'/*.json');
$dataList = [];
foreach($files as $file){
    $data = json_decode(file_get_contents($file),true);
    $data['lastPage'] = $data['lastPage'] ?? 'غير معروف';
    $data['active'] = $data['active'] ?? false;
    $dataList[] = $data;
}
echo json_encode($dataList);
