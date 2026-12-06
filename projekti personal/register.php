<?php

session_start();

require_once 'config.php';

if (isset($_SESSION['user_logged_in'])) {
    header("Location: index.html");
    exit;
}

$error = "";

if (isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (strtolower($username) == "admin") {
        $error = "This username is reserved.";

    } elseif ($password != $confirm_password) {
        $error = "Passwords do not match.";

    } else {

        $stmt = $conn->prepare(
            "SELECT * FROM users WHERE username = ? OR email = ?"
        );

        $stmt->execute([$username, $email]);

        $exists = false;

        foreach ($stmt as $row) {
            $exists = true;
        }

        if ($exists) {
            $error = "Username or email already exists.";

        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (username, email, password)
                VALUES (?, ?, ?)"
            );

            $stmt->execute([$username, $email, $hashed_password]);

            header("Location: login.php?registered=success");
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | Lazdrohu N'Fermë</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #173D2B;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background-color: #FFF8E9;
            width: 100%;
            max-width: 430px;
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #173D2B;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .header p {
            color: #718071;
            font-size: 14px;
        }

        h2 {
            color: #173D2B;
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            display: block;
            color: #26382D;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #D5DCCF;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 15px;
            outline: none;
        }

        input:focus {
            border-color: #FFBD31;
            box-shadow: 0 0 0 3px rgba(255,189,49,0.2);
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #FFBD31;
            color: #173D2B;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #E5A51F;
        }

        .error {
            color: #B83A32;
            text-align: center;
            margin-top: 18px;
        }

        .bottom {
            text-align: center;
            margin-top: 25px;
            color: #718071;
            font-size: 14px;
        }

        .bottom a {
            color: #173D2B;
            font-weight: bold;
            text-decoration: none;
        }

        .bottom a:hover {
            color: #C18A16;
        }

    </style>

</head>

<body>

    <div class="container">

        <div class="header">

            <h1>Lazdrohu N'Fermë</h1>

            <p>Welcome to our farm community</p>

        </div>

        <h2>Create Account</h2>

        <form method="POST">

            <label>Username</label>

            <input type="text"
            name="username"
            placeholder="Choose a username"
            required>

            <label>Email</label>

            <input type="email"
            name="email"
            placeholder="Enter your email"
            required>

            <label>Password</label>

            <input type="password"
            name="password"
            placeholder="Create a password"
            required>

            <label>Confirm Password</label>

            <input type="password"
            name="confirm_password"
            placeholder="Confirm your password"
            required>

            <button type="submit" name="register">
                Create Account
            </button>

        </form>

        <?php if ($error != ""): ?>

            <p class="error">
                <?php echo htmlspecialchars($error); ?>
            </p>

        <?php endif; ?>

        <div class="bottom">

            Already have an account?
            <a href="login.php">Login</a>

        </div>

    </div>

</body>
</html>