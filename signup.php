<?php
include("DBConnect.php");
$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $role = $_POST['role']; 
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $password = $_POST['password'];

    if($role=="user"){
        $sql = "INSERT INTO user_approved (name, contact, password, admin_id) VALUES ('$name','$contact','$password',NULL)";
        $message_text = "✅ Your signup as User is submitted. Waiting for admin approval.";
    } else {
        $sql = "INSERT INTO admin_added (name, contact, password, admin_id) VALUES ('$name','$contact','$password',NULL)";
        $message_text = "✅ Your signup as Admin is submitted. Waiting for approval by another admin.";
    }

    if($conn->query($sql)===TRUE){
        $message = $message_text;
    } else {
        $message = "❌ Error: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up - Inventory Management</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; text-align: center; padding: 50px; }
        form { background: white; display: inline-block; padding: 20px; border-radius: 10px; }
        input, select { display: block; margin: 10px auto; padding: 10px; width: 250px; }
        button { padding: 10px 20px; cursor: pointer; }
        .message { color: green; margin-top: 20px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Sign Up</h1>
    <form method="POST">
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="user">Sign Up as User</option>
            <option value="admin">Sign Up as Admin</option>
        </select>
        <input type="text" name="name" placeholder="Name" required>
        <input type="text" name="contact" placeholder="Contact" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Submit</button>
    </form>

    <?php if($message!=""){ echo "<p class='message'>$message</p>"; } ?>
</body>
</html>
