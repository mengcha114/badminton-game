<?php
require_once 'config.php';
header('Content-Type: application/json');

$roomId = $_GET['roomId'] ?? '';
$selfId = $_GET['selfId'] ?? '';

if (empty($roomId) || empty($selfId)) {
    echo json_encode(['code' => 400, 'msg' => '参数错误']);
    exit;
}

// 查询发给自己的未读信令（from_id不是自己的）
$stmt = $conn->prepare("SELECT * FROM badminton_signals WHERE room_id = ? AND from_id != ? AND is_read = 0 ORDER BY id ASC");
$stmt->bind_param("ss", $roomId, $selfId);
$stmt->execute();
$res = $stmt->get_result();
$signals = [];
while ($row = $res->fetch_assoc()) {
    $signals[] = json_decode($row['signal_data'], true);
    // 标记为已读
    $update = $conn->prepare("UPDATE badminton_signals SET is_read = 1 WHERE id = ?");
    $update->bind_param("i", $row['id']);
    $update->execute();
    $update->close();
}

echo json_encode([
    'code' => 200,
    'data' => $signals
]);

$stmt->close();
$conn->close();
?>
