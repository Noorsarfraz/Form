<?php
include 'db.php';
session_start();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $username, $hashed_password);
        $stmt->fetch();
        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;
            header("Location: home.php");
            exit();
        } else {
            $message = "Invalid password!";
        }
    } else {
        $message = "No account found with that email!";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <p class="eyebrow">Welcome back</p>
        <h2>Login</h2>

        <?php if(isset($_GET['registered']) && $_GET['registered'] == 'success'): ?>
            <div class="msg success">Registration successful! Please login.</div>
        <?php endif; ?>
        <?php if($message): ?>
            <div class="msg error"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" placeholder="you@example.com" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Your password" required>

            <button type="submit">Login</button>
        </form>

        <p class="switch">Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</body>
</html>