<?php
require_once 'config.php';
header('Content-Type: application/json');

$roomId = $_POST['roomId'] ?? '';
$fromId = $_POST['fromId'] ?? '';
$signal = $_POST['signal'] ?? '';

if (empty($roomId) || empty($fromId) || empty($signal)) {
    echo json_encode(['code' => 400, 'msg' => '参数错误']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO badminton_signals (room_id, from_id, signal_data, create_time) VALUES (?, ?, ?, ?)");
$now = time();
$stmt->bind_param("sssi", $roomId, $fromId, $signal, $now);
if ($stmt->execute()) {
    echo json_encode(['code' => 200]);
} else {
    echo json_encode(['code' => 500, 'msg' => '发送信令失败']);
}

$stmt->close();
$conn->close();
?>
