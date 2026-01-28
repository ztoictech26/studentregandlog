<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="glass">
    <h2>Student Login</h2>

    <form action="php/login.php" method="POST">
        <input name="student_id" placeholder="Student ID" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <!-- Invalid login message (ONLY when error occurs) -->
    <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
        <p style="color:#ffcccc; text-align:center; margin-top:10px;">
            <strong>Invalid login credentials.</strong>
        </p>
    <?php endif; ?>

    <!-- Register link (ALWAYS visible) -->
    <p style="text-align:center; margin-top:15px;">
        Not registered yet?
        <a href="enroll.html" style="color:#ffd700; font-weight:bold;">
            Register here
        </a>
    </p>
</div>

</body>
</html>
