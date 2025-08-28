<?php
// fetch.php - Return rooms from DB as JSON
header('Content-Type: application/json');

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'booking';

try {
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($mysqli->connect_errno) throw new Exception('DB connect failed: ' . $mysqli->connect_error);
    $mysqli->set_charset('utf8mb4');

    // Get current date and time
    $currentDate = date('Y-m-d');
    $currentTime = date('H:i:s');
    
    // Get all rooms
    $res = $mysqli->query('SELECT RoomID, RoomName, Capacity, IsAvailable FROM Rooms ORDER BY RoomName');
    $rooms = [];
    
    while ($row = $res->fetch_assoc()) {
        // Check if this room has an active booking (meeting happening right now)
        $activeBookingCheck = $mysqli->prepare('
            SELECT BookingID, MeetingTitle, FullName, MeetingTime
            FROM Bookings 
            WHERE RoomID = ? 
            AND MeetingDate = ? 
            AND MeetingTime <= ? 
            AND DATE_ADD(MeetingTime, INTERVAL 2 HOUR) > ?
        ');
        
        $activeBookingCheck->bind_param('ssss', $row['RoomID'], $currentDate, $currentTime, $currentTime);
        $activeBookingCheck->execute();
        $activeBooking = $activeBookingCheck->get_result()->fetch_assoc();
        $activeBookingCheck->close();
        
        // Determine room status
        $status = 'Available';
        $isCurrentlyInUse = false;
        
        if ($activeBooking) {
            $status = 'In Use';
            $isCurrentlyInUse = true;
        } else {
            // Check if room has any future bookings today
            $futureBookingCheck = $mysqli->prepare('
                SELECT COUNT(*) as future_count
                FROM Bookings 
                WHERE RoomID = ? 
                AND MeetingDate = ? 
                AND MeetingTime > ?
            ');
            
            $futureBookingCheck->bind_param('sss', $row['RoomID'], $currentDate, $currentTime);
            $futureBookingCheck->execute();
            $futureCount = $futureBookingCheck->get_result()->fetch_assoc()['future_count'];
            $futureBookingCheck->close();
            
            if ($futureCount > 0) {
                $status = 'Booked';
            }
        }
        
        $rooms[] = [
            'id' => $row['RoomID'],
            'name' => $row['RoomName'],
            'capacity' => $row['Capacity'],
            'isAvailable' => !$isCurrentlyInUse && $row['IsAvailable'] == 1,
            'status' => $status,
            'isCurrentlyInUse' => $isCurrentlyInUse,
            'activeMeeting' => $activeBooking ? [
                'title' => $activeBooking['MeetingTitle'],
                'bookedBy' => $activeBooking['FullName'],
                'startTime' => $activeBooking['MeetingTime'],
                'endTime' => date('H:i', strtotime($activeBooking['MeetingTime'] . ' +2 hours'))
            ] : null
        ];
    }
    
    echo json_encode([ 'success' => true, 'rooms' => $rooms ]); 
    exit;
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([ 'success' => false, 'message' => $e->getMessage() ]);
}
