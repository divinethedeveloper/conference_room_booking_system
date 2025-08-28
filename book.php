<?php
// book.php - Handle booking submission and insert into database
// Response will be JSON
header('Content-Type: application/json');

// Database configuration - update these to match your environment
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'booking';

$response = [ 'success' => false, 'message' => 'Unknown error' ];

try {
    // Ensure POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode([ 'success' => false, 'message' => 'Method Not Allowed' ]);
        exit;
    }

    // Collect and sanitize input
    $fullName = trim($_POST['fullName'] ?? '');
    $division = trim($_POST['division'] ?? '');
    $meetingTitle = trim($_POST['meetingTitle'] ?? '');
    $attendeesRange = trim($_POST['attendeesRange'] ?? '');
    $meetingRoom = trim($_POST['meetingRoom'] ?? ''); // RoomID
    $date = trim($_POST['date'] ?? '');
    $time = trim($_POST['time'] ?? '');
    $purpose = trim($_POST['purpose'] ?? '');

    // Validate required fields
    if ($fullName === '' || $division === '' || $meetingTitle === '' || $attendeesRange === '' || $meetingRoom === '' || $date === '' || $time === '' || $purpose === '') {
        echo json_encode([ 'success' => false, 'message' => 'Please fill in all required fields.' ]);
        exit;
    }

    // Basic value checks
    $validAttendeeRanges = ['1-5','6-20','21-40','>40'];
    if (!in_array($attendeesRange, $validAttendeeRanges, true)) {
        echo json_encode([ 'success' => false, 'message' => 'Invalid attendees range.' ]);
        exit;
    }

    // Create DB connection
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($mysqli->connect_errno) {
        throw new Exception('Database connection failed: ' . $mysqli->connect_error);
    }
    $mysqli->set_charset('utf8mb4');

    // Optional: verify room exists and is available
    $roomCheck = $mysqli->prepare('SELECT RoomID, IsAvailable FROM Rooms WHERE RoomID = ?');
    $roomCheck->bind_param('s', $meetingRoom);
    $roomCheck->execute();
    $room = $roomCheck->get_result()->fetch_assoc();
    $roomCheck->close();

    if (!$room) {
        echo json_encode([ 'success' => false, 'message' => 'Selected room does not exist.' ]);
        $mysqli->close();
        exit;
    }

    // Check for 2-hour meeting conflicts
    $meetingDateTime = $date . ' ' . $time;
    $meetingStart = new DateTime($meetingDateTime);
    $meetingEnd = clone $meetingStart;
    $meetingEnd->add(new DateInterval('PT2H')); // Add 2 hours

    // Check if there are any existing bookings that overlap with this 2-hour period
    $conflictCheck = $mysqli->prepare('
        SELECT BookingID, MeetingTitle, MeetingDate, MeetingTime, FullName 
        FROM Bookings 
        WHERE RoomID = ? 
        AND MeetingDate = ? 
        AND (
            (MeetingTime <= ? AND DATE_ADD(MeetingTime, INTERVAL 2 HOUR) > ?) OR
            (MeetingTime < ? AND DATE_ADD(MeetingTime, INTERVAL 2 HOUR) >= ?) OR
            (MeetingTime >= ? AND MeetingTime < ?)
        )
    ');
    
    $meetingTimeStr = $time;
    $meetingEndTimeStr = $meetingEnd->format('H:i:s');
    
    $conflictCheck->bind_param('ssssssss', 
        $meetingRoom, 
        $date, 
        $meetingTimeStr, 
        $meetingTimeStr, 
        $meetingEndTimeStr, 
        $meetingEndTimeStr, 
        $meetingTimeStr, 
        $meetingEndTimeStr
    );
    
    $conflictCheck->execute();
    $conflicts = $conflictCheck->get_result()->fetch_all(MYSQLI_ASSOC);
    $conflictCheck->close();

    if (!empty($conflicts)) {
        $conflictDetails = [];
        foreach ($conflicts as $conflict) {
            $conflictStart = $conflict['MeetingTime'];
            $conflictEnd = date('H:i', strtotime($conflict['MeetingTime'] . ' +2 hours'));
            $conflictDetails[] = "Meeting: '{$conflict['MeetingTitle']}' by {$conflict['FullName']} ({$conflictStart} - {$conflictEnd})";
        }
        
        echo json_encode([ 
            'success' => false, 
            'message' => 'This room is already booked for the requested time. All meetings last 2 hours. Conflicting bookings: ' . implode(', ', $conflictDetails)
        ]);
        $mysqli->close();
        exit;
    }

    // Insert booking
    $stmt = $mysqli->prepare('INSERT INTO Bookings (RoomID, FullName, Division, MeetingTitle, AttendeesRange, MeetingDate, MeetingTime, Purpose, BookingDateTime) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())');
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $mysqli->error);
    }

    $stmt->bind_param(
        'ssssssss',
        $meetingRoom,
        $fullName,
        $division,
        $meetingTitle,
        $attendeesRange,
        $date,
        $time,
        $purpose
    );

    if (!$stmt->execute()) {
        throw new Exception('Execute failed: ' . $stmt->error);
    }

    $stmt->close();
    $mysqli->close();

    echo json_encode([ 'success' => true, 'message' => 'Your booking has been submitted.' ]);
    exit;

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([ 'success' => false, 'message' => 'Server error: ' . $e->getMessage() ]);
    exit;
}
