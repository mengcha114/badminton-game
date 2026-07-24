<?php
require_once 'config.php';
header('Content-Type: application/json');

// 生成6位房间号
function generateRoomId() {
    return str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
}

// 生成用户ID
$userId = uniqid() . rand(100, 999);
$roomId = generateRoomId();
$now = time();

// 确保房间号不重复
do {
    $res = $conn->query("SELECT id FROM badminton_rooms WHERE id = '$roomId'");
    if ($res->num_rows == 0) break;
    $roomId = generateRoomId();
} while (true);

// 插入房间
$stmt = $conn->prepare("INSERT INTO badminton_rooms (id, host_id, create_time, status) VALUES (?, ?, ?, 0)");
$stmt->bind_param("ssi", $roomId, $userId, $now);
if ($stmt->execute()) {
    echo json_encode([
        'code' => 200,
        'data' => [
            'roomId' => $roomId,
            'userId' => $userId,
            'isHost' => true
        ]
    ]);
} else {
    echo json_encode(['code' => 500, 'msg' => '创建房间失败']);
}

$stmt->close();
$conn->close();
?>
