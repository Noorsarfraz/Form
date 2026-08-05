<?php
include 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['check_email'])) {
    $user = trim($_POST['username']);
    $email = trim($_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Check if email already exists server-side as well
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $message = "Email is already registered!";
    } else {
        $stmt->close();
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $user, $email, $pass);
        if ($stmt->execute()) {
            header("Location: login.php?registered=success");
            exit();
        } else {
            $message = "Error: " . $conn->error;
        }
    }
    $stmt->close();
}

// AJAX endpoint to check email existence
if (isset($_POST['check_email'])) {
    $email = trim($_POST['email']);
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    echo $stmt->num_rows > 0 ? "exists" : "available";
    $stmt->close();
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <p class="eyebrow">Step one</p>
        <h2>Register</h2>
        <?php if($message): ?>
            <div class="msg error"><?php echo $message; ?></div>
        <?php endif; ?>
        <form action="register.php" method="POST" id="regForm">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" id="email" placeholder="Email Address" required>
            <div id="emailMsg" class="msg"></div>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" id="submitBtn">Register</button>
        </form>
        <p class="switch">Already have an account? <a href="login.php">Login here</a></p>
    </div>

    <script>
        const emailInput = document.getElementById('email');
        const emailMsg = document.getElementById('emailMsg');
        const submitBtn = document.getElementById('submitBtn');

        emailInput.addEventListener('blur', function() {
            const email = emailInput.value;
            if (email.trim() === '') return;

            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'register.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (this.status === 200) {
                    if (this.responseText.trim() === 'exists') {
                        emailMsg.textContent = 'This email is already registered!';
                        emailMsg.className = 'msg error';
                        submitBtn.disabled = true;
                    } else {
                        emailMsg.textContent = 'Email is available.';
                        emailMsg.className = 'msg success';
                        submitBtn.disabled = false;
                    }
                }
            }
            xhr.send('check_email=1&email=' + encodeURIComponent(email));
        });
    </script>
</body>
</html>