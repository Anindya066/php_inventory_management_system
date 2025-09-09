<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Inventory Management</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; text-align: center; padding: 50px; }
        .btn { padding: 12px 30px; margin: 15px; font-size: 16px; border: none; border-radius: 8px; cursor: pointer; color: white; }
        .user-btn { background: #007BFF; }
        .admin-btn { background: #28A745; }
        .form-container { margin-top: 30px; display: none; }
        form { background: white; padding: 20px; border-radius: 10px; display: inline-block; }
        input { display: block; margin: 10px auto; padding: 10px; width: 250px; }
        .submit-btn { background: #333; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; }
    </style>
    <script>
        function showForm(type) {
            document.getElementById("userForm").style.display = "none";
            document.getElementById("adminForm").style.display = "none";
            if(type === 'user') document.getElementById("userForm").style.display = "block";
            if(type === 'admin') document.getElementById("adminForm").style.display = "block";
        }
    </script>
</head>
<body>
    <h1>Login</h1>
    <button class="btn user-btn" onclick="showForm('user')">Login as User</button>
    <button class="btn admin-btn" onclick="showForm('admin')">Login as Admin</button>

    <!-- User Login Form -->
    <div id="userForm" class="form-container">
        <form method="POST" action="process_login.php">
            <h2>User Login</h2>
            <input type="hidden" name="role" value="user">
            <input type="text" name="user_id" placeholder="User ID" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="submit-btn">Login</button>
        </form>
    </div>

    <!-- Admin Login Form -->
    <div id="adminForm" class="form-container">
        <form method="POST" action="process_login.php">
            <h2>Admin Login</h2>
            <input type="hidden" name="role" value="admin">
            <input type="text" name="admin_id" placeholder="Admin ID" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="submit-btn">Login</button>
        </form>
    </div>
</body>
</html>

