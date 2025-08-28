<?php
header('Content-Type: application/json');

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'booking';

try {
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($mysqli->connect_errno) throw new Exception('DB connect failed: ' . $mysqli->connect_error);
    $mysqli->set_charset('utf8mb4');

    $action = $_REQUEST['action'] ?? 'list';

    if ($action === 'list') {
        $res = $mysqli->query('SELECT RoomID, RoomName, Capacity, IsAvailable FROM Rooms ORDER BY RoomName');
        $rooms = [];
        while ($row = $res->fetch_assoc()) { $row['IsAvailable'] = (int)$row['IsAvailable']; $rooms[] = $row; }
        echo json_encode([ 'success' => true, 'rooms' => $rooms ]); exit;
    }

    if ($action === 'get') {
        $roomId = $_GET['RoomID'] ?? '';
        $stmt = $mysqli->prepare('SELECT RoomID, RoomName, Capacity, IsAvailable FROM Rooms WHERE RoomID = ?');
        $stmt->bind_param('s', $roomId);
        $stmt->execute();
        $room = $stmt->get_result()->fetch_assoc();
        echo json_encode([ 'success' => (bool)$room, 'room' => $room, 'message' => $room ? null : 'Not found' ]); exit;
    }

    if ($action === 'create') {
        $roomId = trim($_POST['RoomID'] ?? '');
        $name = trim($_POST['RoomName'] ?? '');
        $capacity = (int)($_POST['Capacity'] ?? 0);
        $isAvailable = (int)($_POST['IsAvailable'] ?? 0);
        if ($roomId === '' || $name === '' || $capacity <= 0) throw new Exception('Invalid data');
        $stmt = $mysqli->prepare('INSERT INTO Rooms (RoomID, RoomName, Capacity, IsAvailable) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssii', $roomId, $name, $capacity, $isAvailable);
        if (!$stmt->execute()) throw new Exception($stmt->error);
        echo json_encode([ 'success' => true ]); exit;
    }

    if ($action === 'update') {
        $roomId = trim($_POST['RoomID'] ?? '');
        $name = trim($_POST['RoomName'] ?? '');
        $capacity = (int)($_POST['Capacity'] ?? 0);
        $isAvailable = (int)($_POST['IsAvailable'] ?? 0);
        if ($roomId === '' || $name === '' || $capacity <= 0) throw new Exception('Invalid data');
        $stmt = $mysqli->prepare('UPDATE Rooms SET RoomName = ?, Capacity = ?, IsAvailable = ? WHERE RoomID = ?');
        $stmt->bind_param('siis', $name, $capacity, $isAvailable, $roomId);
        if (!$stmt->execute()) throw new Exception($stmt->error);
        echo json_encode([ 'success' => true ]); exit;
    }

    if ($action === 'delete') {
        $roomId = trim($_POST['RoomID'] ?? '');
        if ($roomId === '') throw new Exception('RoomID required');
        $stmt = $mysqli->prepare('DELETE FROM Rooms WHERE RoomID = ?');
        $stmt->bind_param('s', $roomId);
        if (!$stmt->execute()) throw new Exception($stmt->error);
        echo json_encode([ 'success' => true ]); exit;
    }

    echo json_encode([ 'success' => false, 'message' => 'Unknown action' ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([ 'success' => false, 'message' => $e->getMessage() ]);
}
