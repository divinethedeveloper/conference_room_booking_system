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
        $res = $mysqli->query('SELECT UserID, FullName, Division, Email FROM Users ORDER BY FullName');
        $users = [];
        while ($row = $res->fetch_assoc()) { $users[] = $row; }
        echo json_encode([ 'success' => true, 'users' => $users ]); exit;
    }

    if ($action === 'get') {
        $userId = (int)($_GET['UserID'] ?? 0);
        $stmt = $mysqli->prepare('SELECT UserID, FullName, Division, Email FROM Users WHERE UserID = ?');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        echo json_encode([ 'success' => (bool)$user, 'user' => $user, 'message' => $user ? null : 'Not found' ]); exit;
    }

    if ($action === 'create') {
        $fullName = trim($_POST['FullName'] ?? '');
        $division = trim($_POST['Division'] ?? '');
        $email = trim($_POST['Email'] ?? '');
        if ($fullName === '' || $division === '' || $email === '') throw new Exception('Invalid data');
        $stmt = $mysqli->prepare('INSERT INTO Users (FullName, Division, Email) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $fullName, $division, $email);
        if (!$stmt->execute()) throw new Exception($stmt->error);
        echo json_encode([ 'success' => true ]); exit;
    }

    if ($action === 'update') {
        $userId = (int)($_POST['UserID'] ?? 0);
        $fullName = trim($_POST['FullName'] ?? '');
        $division = trim($_POST['Division'] ?? '');
        $email = trim($_POST['Email'] ?? '');
        if ($userId <= 0 || $fullName === '' || $division === '' || $email === '') throw new Exception('Invalid data');
        $stmt = $mysqli->prepare('UPDATE Users SET FullName = ?, Division = ?, Email = ? WHERE UserID = ?');
        $stmt->bind_param('sssi', $fullName, $division, $email, $userId);
        if (!$stmt->execute()) throw new Exception($stmt->error);
        echo json_encode([ 'success' => true ]); exit;
    }

    if ($action === 'delete') {
        $userId = (int)($_POST['UserID'] ?? 0);
        if ($userId <= 0) throw new Exception('UserID required');
        $stmt = $mysqli->prepare('DELETE FROM Users WHERE UserID = ?');
        $stmt->bind_param('i', $userId);
        if (!$stmt->execute()) throw new Exception($stmt->error);
        echo json_encode([ 'success' => true ]); exit;
    }

    echo json_encode([ 'success' => false, 'message' => 'Unknown action' ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([ 'success' => false, 'message' => $e->getMessage() ]);
}
