<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

require_once 'config.php';

$error = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "admin") {

        session_regenerate_id(true);

        $_SESSION['admin_logged_in'] = true;

        header("Location: admin/messages.php");
        exit;

    }

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE username = ?"
    );

    $stmt->execute([$username]);

    $user_found = false;

    foreach ($stmt as $row) {

        if (password_verify($password, $row['password'])) {

            $user_found = true;

            session_regenerate_id(true);

            $_SESSION['user_logged_in'] = true;
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];

            header("Location: index.php");
            exit;

        }
    }

    if (!$user_found) {
        $error = "Incorrect username or password.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Lazdrohu N'Fermë</title>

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
            max-width: 420px;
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

        .success {
            color: #285A3D;
            text-align: center;
            margin-bottom: 20px;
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

            <p>Welcome back to our farm community</p>

        </div>

        <h2>Login</h2>

        <?php if (isset($_GET['registered'])): ?>

            <p class="success">
                Account created successfully! You can now log in.
            </p>

        <?php endif; ?>

        <form method="POST">

            <label>Username</label>

            <input type="text"
            name="username"
            placeholder="Enter your username"
            required>

            <label>Password</label>

            <input type="password"
            name="password"
            placeholder="Enter your password"
            required>

            <button type="submit" name="login">
                Login
            </button>

        </form>

        <?php if ($error != ""): ?>

            <p class="error">
                <?php echo htmlspecialchars($error); ?>
            </p>

        <?php endif; ?>

        <div class="bottom">

            Don't have an account?
            <a href="register.php">Register</a>

        </div>

    </div>

</body>
</html>