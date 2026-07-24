<?php
require_once 'config.php';
header('Content-Type: application/json');

$roomId = $_POST['roomId'] ?? '';
if (empty($roomId)) {
    echo json_encode(['code' => 400, 'msg' => '请输入房间号']);
    exit;
}

// 查询房间
$stmt = $conn->prepare("SELECT * FROM badminton_rooms WHERE id = ?");
$stmt->bind_param("s", $roomId);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows == 0) {
    echo json_encode(['code' => 404, 'msg' => '房间不存在']);
    exit;
}
$room = $res->fetch_assoc();
if ($room['status'] != 0) {
    echo json_encode(['code' => 403, 'msg' => '房间已开始游戏或已结束']);
    exit;
}

// 生成加入者ID
$userId = uniqid() . rand(100, 999);
// 更新房间状态为游戏中
$update = $conn->prepare("UPDATE badminton_rooms SET status = 1 WHERE id = ?");
$update->bind_param("s", $roomId);
$update->execute();

echo json_encode([
    'code' => 200,
    'data' => [
        'roomId' => $roomId,
        'userId' => $userId,
        'hostId' => $room['host_id'],
        'isHost' => false
    ]
]);

$stmt->close();
$update->close();
$conn->close();
?>
