<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if($_SERVER['REQUEST_METHOD']==='OPTIONS') exit(0);
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
if(!$data || !isset($data['uuid'])){
    echo json_encode(['success'=>false,'message'=>'بيانات غير صالحة']); exit;
}

$uuid = $data['uuid'];
$dir = __DIR__.'/users';
if(!is_dir($dir)) mkdir($dir,0777,true);

$file = $dir.'/'.$uuid.'.json';
$existing = [];
if(file_exists($file)) $existing = json_decode(file_get_contents($file),true);

$merged = array_merge($existing,$data);
$merged['active'] = true;
$merged['lastHeartbeat'] = time();

file_put_contents($file,json_encode($merged,JSON_PRETTY_PRINT));
echo json_encode(['success'=>true,'uuid'=>$uuid]);
