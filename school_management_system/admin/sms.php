<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../index.php');
    exit();
}

include '../db.php';

$sent = 0;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'];
    $message = trim($_POST['message']);
    if (!$message) {
        $error = 'Message cannot be empty';
    } else {
        // gather phone numbers based on role
        $phones = [];
        if ($role === 'parents') {
            $res = mysqli_query($conn, "SELECT phone FROM parents WHERE phone <> ''");
        } elseif ($role === 'teachers') {
            $res = mysqli_query($conn, "SELECT phone FROM teachers WHERE phone <> ''");
        } elseif ($role === 'students') {
            $res = mysqli_query($conn, "SELECT phone FROM students WHERE phone <> ''");
        } else {
            $res = null;
        }
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $phones[] = $row['phone'];
            }
        }
        // send SMS one by one
        foreach ($phones as $num) {
            send_sms($num, $message);
            $sent++;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Send SMS Notification</title>
    <style>
        body{font-family:Arial;background:#f5f5f5;padding:20px}
        .container{max-width:600px;margin:0 auto;background:#fff;padding:30px;border-radius:8px;box-shadow:0 2px 10px rgba(0,0,0,0.1)}
        input,select,textarea{width:100%;padding:8px;margin-bottom:15px;border:1px solid #ddd;border-radius:4px;box-sizing:border-box}
        button{background:#28a745;color:#fff;padding:10px 20px;border:none;border-radius:4px;cursor:pointer}
        button:hover{background:#218838}
        .success{background:#d4edda;color:#155724;padding:10px;border-radius:4px;margin-bottom:20px}
        .error{background:#f8d7da;color:#721c24;padding:10px;border-radius:4px;margin-bottom:20px}
    </style>
</head>
<body>
<div class="container">
    <h2>📲 Send SMS Notification</h2>
    <?php if ($error): ?><div class="error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($sent): ?><div class="success"><?php echo $sent; ?> messages queued</div><?php endif; ?>
    <form method="POST">
        <label>Send to</label>
        <select name="role">
            <option value="parents">Parents</option>
            <option value="teachers">Teachers</option>
            <option value="students">Students</option>
        </select>
        <label>Message</label>
        <textarea name="message" rows="5" required></textarea>
        <button type="submit">Send SMS</button>
    </form>
    <p><a href="dashboard.php">← Back to Dashboard</a></p>
</div>
</body>
</html>