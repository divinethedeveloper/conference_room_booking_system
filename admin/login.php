<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'booking';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username !== '' && $password !== '') {
        $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
        if ($mysqli->connect_errno) {
            $error = 'Database connection failed';
        } else {
            $mysqli->set_charset('utf8mb4');
            $stmt = $mysqli->prepare('SELECT AdminID, Username, PasswordHash FROM Admins WHERE Username = ?');
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $res = $stmt->get_result();
            $admin = $res->fetch_assoc();
            if ($admin && password_verify($password, $admin['PasswordHash'])) {
                $_SESSION['admin_id'] = (int)$admin['AdminID'];
                $_SESSION['admin_username'] = $admin['Username'];
                header('Location: index.php');
                exit;
            } else {
                $error = 'Invalid credentials';
            }
            $stmt->close();
            $mysqli->close();
        }
    } else {
        $error = 'Please enter username and password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root { --primary-green: #449474; --accent-gold: #FFD700; --dark-grey: #333; }
        body { font-family: 'Inter', sans-serif; }
        .bg-primary-green { background-color: var(--primary-green); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-50">
    <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md">
        <h1 class="text-2xl font-bold text-center text-primary-green mb-6">Admin Login</h1>
        <?php if ($error): ?>
        <div class="mb-4 text-sm text-red-600"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST" action="login.php" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <input type="text" name="username" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-primary-green">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-primary-green">
            </div>
            <button type="submit" class="w-full bg-primary-green text-white font-semibold py-3 rounded-full">Login</button>
        </form>
    </div>
</body>
</html>
