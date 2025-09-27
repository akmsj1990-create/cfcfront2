<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit(0);
$data = json_decode(file_get_contents('php://input'), true);
if(!$data || !isset($data['uuid']) || !isset($data['status'])) exit;

$file = __DIR__."/users/{$data['uuid']}.json";
if(!file_exists($file)) exit;

$user = json_decode(file_get_contents($file), true);
$user['status'] = $data['status'];
if(isset($data['message'])) $user['message'] = $data['message'];
file_put_contents($file, json_encode($user, JSON_PRETTY_PRINT));
echo json_encode(['success'=>true]);
?>
