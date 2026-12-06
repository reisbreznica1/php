<?php

session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

require_once '../config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: messages.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM messages WHERE id = ?");
$stmt->execute([$id]);

$message_found = false;

foreach ($stmt as $row) {

    $name = $row['name'];
    $email = $row['email'];
    $message = $row['message'];

    $message_found = true;
}

if (!$message_found) {
    header("Location: messages.php");
    exit;
}

if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $stmt = $conn->prepare(
        "UPDATE messages SET name = ?, email = ?, message = ? WHERE id = ?"
    );

    $stmt->execute([$name, $email, $message, $id]);

    header("Location: messages.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Message</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            background-color: #173D2B;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 35px;
            background-color: #FFF8E9;
            border-radius: 12px;
        }

        h1 {
            color: #173D2B;
            text-align: center;
            margin-bottom: 30px;
        }

        label {
            color: #173D2B;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            font-family: Arial, sans-serif;
        }

        textarea {
            height: 150px;
            resize: vertical;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #FFBD31;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 15px;
            background-color: #FFBD31;
            color: #173D2B;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #e5a91f;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #173D2B;
            text-decoration: none;
            font-weight: bold;
        }

        .back:hover {
            color: #b8860b;
        }

    </style>

</head>

<body>

    <div class="container">

        <h1>Edit Message</h1>

        <form method="POST">

            <label>Name:</label>

            <input
                type="text"
                name="name"
                value="<?php echo htmlspecialchars($name); ?>"
                required
            >

            <br><br>

            <label>Email:</label>

            <input
                type="email"
                name="email"
                value="<?php echo htmlspecialchars($email); ?>"
                required
            >

            <br><br>

            <label>Message:</label>

            <textarea name="message" required><?php echo htmlspecialchars($message); ?></textarea>

            <button type="submit" name="update">
                Update Message
            </button>

        </form>

        <a href="messages.php" class="back">
            ← Back to Messages
        </a>

    </div>

</body>
</html>