<?php
$db = new SQLite3('database.db');
$user = $_POST['username'] ?? '';
$pass = $_POST['password'] ?? '';

$stmt = $db->prepare('SELECT * FROM users WHERE username = :user AND password = :pass');
$stmt->bindValue(':user', $user, SQLITE3_TEXT);
$stmt->bindValue(':pass', $pass, SQLITE3_TEXT);
$result = $stmt->execute();
$row = $result->fetchArray();
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="result-wrapper">
        <div class="panel result-card" style="border-color: var(--cyan);">
            <div class="panel-label">SECURE_EXECUTION</div>
            
            <div class="terminal" style="height: auto; margin-bottom: 25px; border-color: var(--cyan);">
                <span style="color: var(--cyan);">[SYSTEM_STATUS]</span><br>
                Prepared Statements Active. Malicious characters treated strictly as string data.
            </div>

            <div style="text-align: center; margin-bottom: 30px;">
                <?php if ($row): ?>
                    <h1 style="font-family: 'Orbitron'; color: var(--cyan);">AUTHORIZED_LOGIN</h1>
                <?php else: ?>
                    <h1 style="font-family: 'Orbitron'; color: var(--cyan); margin-bottom: 10px;">ATTACK_NEUTRALIZED</h1>
                    <p style="color: #888;">Access Denied. Defense protocol successful.</p>
                <?php endif; ?>
            </div>

            <a href="index.html" class="btn btn-secure">RETURN TO DASHBOARD</a>
        </div>
    </div>
</body>
</html>