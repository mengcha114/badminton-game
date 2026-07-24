<?php
require_once 'config.php';
header('Content-Type: application/json');

$roomId = $_POST['roomId'] ?? '';
$p1Name = $_POST['p1Name'] ?? '玩家1';
$p2Name = $_POST['p2Name'] ?? '玩家2';
$score1 = intval($_POST['score1'] ?? 0);
$score2 = intval($_POST['score2'] ?? 0);

if (empty($roomId)) {
    echo json_encode(['code' => 400, 'msg' => '参数错误']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO badminton_scores (room_id, player1_name, player2_name, score1, score2) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssii", $roomId, $p1Name, $p2Name, $score1, $score2);
if ($stmt->execute()) {
    echo json_encode(['code' => 200]);
} else {
    echo json_encode(['code' => 500, 'msg' => '保存分数失败']);
}

// 更新房间状态为已结束
$update = $conn->prepare("UPDATE badminton_rooms SET status = 2 WHERE id = ?");
$update->bind_param("s", $roomId);
$update->execute();

$stmt->close();
$update->close();
$conn->close();
?>
