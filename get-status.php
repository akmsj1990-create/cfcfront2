<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
if($_SERVER['REQUEST_METHOD']==='OPTIONS') exit(0);
header('Content-Type: application/json');

$uuid = $_GET['uuid'] ?? '';
$file = __DIR__.'/users/'.$uuid.'.json';
if(!$uuid || !file_exists($file)){
    echo json_encode(['success'=>false,'message'=>'لا يوجد مستخدم']); exit;
}

$user = json_decode(file_get_contents($file),true);
$status = $user['status'] ?? 'pending'; // pending, approved, rejected
$message = $user['message'] ?? '';

echo json_encode(['success'=>true,'status'=>$status,'message'=>$message]);
