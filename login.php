<?php
$db = new SQLite3('database.db');
$user = $_POST['username'] ?? '';
$pass = $_POST['password'] ?? '';
$query = "SELECT * FROM users WHERE username = '$user' AND password = '$pass'";
$result = $db->query($query);
$row = $result ? $result->fetchArray() : false;
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="result-wrapper">
        <div class="panel result-card" style="border-color: var(--magenta);">
            <div class="panel-label" style="background: var(--magenta); color: #fff;">EXECUTION_RESULT</div>
            
            <div class="terminal" style="height: auto; margin-bottom: 25px;">
                <span style="color: var(--cyan);">[SQL_EXECUTED]</span><br>
                <?php echo htmlspecialchars($query); ?>
            </div>

            <div style="text-align: center; margin-bottom: 30px;">
                <?php if ($row): ?>
                    <h1 style="font-family: 'Orbitron'; color: var(--cyan); margin-bottom: 10px;">ACCESS_GRANTED</h1>
                    <p>IMPERSONATING: <span style="color: var(--magenta); font-weight: bold;"><?php echo htmlspecialchars($row['username']); ?></span></p>
                <?php else: ?>
                    <h1 style="font-family: 'Orbitron'; color: var(--magenta); margin-bottom: 10px;">ACCESS_DENIED</h1>
                    <p style="color: #888;">Authentication Failed.</p>
                <?php endif; ?>
            </div>

            <a href="index.html" class="btn btn-cyan">RETURN TO DASHBOARD</a>
        </div>
    </div>
</body>
</html>