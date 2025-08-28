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
        $res = $mysqli->query('
            SELECT b.BookingID, b.RoomID, r.RoomName, b.FullName, b.Division, 
                   b.MeetingTitle, b.AttendeesRange, b.MeetingDate, b.MeetingTime, 
                   b.Purpose, b.BookingDateTime
            FROM Bookings b
            LEFT JOIN Rooms r ON b.RoomID = r.RoomID
            ORDER BY b.BookingDateTime DESC
        ');
        $bookings = [];
        while ($row = $res->fetch_assoc()) { 
            $bookings[] = $row; 
        }
        echo json_encode([ 'success' => true, 'bookings' => $bookings ]); 
        exit;
    }

    if ($action === 'delete') {
        $bookingId = (int)($_POST['BookingID'] ?? 0);
        if ($bookingId <= 0) throw new Exception('BookingID required');
        $stmt = $mysqli->prepare('DELETE FROM Bookings WHERE BookingID = ?');
        $stmt->bind_param('i', $bookingId);
        if (!$stmt->execute()) throw new Exception($stmt->error);
        echo json_encode([ 'success' => true ]); 
        exit;
    }

    echo json_encode([ 'success' => false, 'message' => 'Unknown action' ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([ 'success' => false, 'message' => $e->getMessage() ]);
}

