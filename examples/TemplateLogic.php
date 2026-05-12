<!DOCTYPE html>
<html>
<head>
    <title>PHP Template Example</title>
</head>
<body>
    <?php
        $user_role = "admin";
        $can_edit = ($user_role === "admin");
    ?>

    <h1>Dashboard</h1>
    
    <?php if ($can_edit): ?>
        <div class="admin-panel">
            <p>Welcome, Administrator. You have full access.</p>
            <button onclick="alert('Accessing Secrets...')">Manage Database</button>
        </div>
    <?php else: ?>
        <p>Welcome, User. You have read-only access.</p>
    <?php endif; ?>

    <footer style="margin-top: 50px; color: #666;">
        &copy; <?php echo date("Y"); ?> Secure Systems Inc.
    </footer>
</body>
</html>
