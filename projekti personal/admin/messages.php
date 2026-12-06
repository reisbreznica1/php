<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

require_once '../config.php';

$stmt = $conn->prepare("SELECT * FROM messages ORDER BY id DESC");
$stmt->execute();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Messages | Lazdrohu N'Fermë</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #173D2B;
            color: #26382D;
            padding: 40px 20px;
        }

        .container {
            max-width: 950px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h1 {
            color: #FFF8E9;
            font-size: 32px;
        }

        .header p {
            color: #D9E3D9;
            margin-top: 8px;
        }

        .logout {
            background-color: #FFBD31;
            color: #173D2B;
            text-decoration: none;
            padding: 12px 22px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        .logout:hover {
            background-color: #E5A51F;
        }

        .messages {
            background-color: #FFF8E9;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }

        .messages h2 {
            color: #173D2B;
            margin-bottom: 15px;
            font-size: 22px;
        }

        .messages p {
            margin-bottom: 12px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .label {
            font-weight: bold;
            color: #47704F;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 20px;
            align-items: center;
        }

        .edit {
            background-color: #173D2B;
            color: white;
            text-decoration: none;
            padding: 9px 18px;
            border-radius: 6px;
        }

        .delete {
            background-color: #B83A32;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .edit:hover {
            background-color: #285A3D;
        }

        .delete:hover {
            background-color: #922B25;
        }

        .empty {
            background-color: #FFF8E9;
            padding: 40px;
            text-align: center;
            border-radius: 12px;
        }

        .empty h2 {
            color: #173D2B;
            margin-bottom: 10px;
        }

        .empty p {
            color: #66756A;
        }

        .footer {
            text-align: center;
            color: #D9E3D9;
            margin-top: 35px;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .header h1 {
                font-size: 25px;
            }

            .messages {
                padding: 20px;
            }
        }

    </style>

</head>

<body>

    <div class="container">

        <div class="header">

            <div>
                <h1>Received Messages</h1>
                <p>Manage messages sent by website visitors.</p>
            </div>

            <a href="admin_logout.php" class="logout">
                Logout
            </a>

        </div>

        <?php

        $found = false;

        foreach ($stmt as $row):

            $found = true;

        ?>

            <div class="messages">

                <h2>
                    <?php echo htmlspecialchars($row['name']); ?>
                </h2>

                <p>
                    <span class="label">Email:</span>
                    <?php echo htmlspecialchars($row['email']); ?>
                </p>

                <p>
                    <span class="label">Message:</span><br>
                    <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                </p>

                <div class="actions">

                    <a class="edit"
                    href="edit_message.php?id=<?php echo $row['id']; ?>">
                        Edit
                    </a>

                    <form action="delete.php" method="POST">

                        <input type="hidden" name="id"
                        value="<?php echo $row['id']; ?>">

                        <button
                            type="submit"
                            name="delete"
                            class="delete"
                            onclick="return confirm('Are you sure you want to delete this message?')">

                            Delete

                        </button>

                    </form>

                </div>

            </div>

        <?php endforeach; ?>

        <?php if (!$found): ?>

            <div class="empty">

                <h2>No messages yet</h2>

                <p>Messages sent through your contact page will appear here.</p>

            </div>

        <?php endif; ?>

        <div class="footer">
            Lazdrohu N'Fermë | Admin Panel
        </div>

    </div>

</body>
</html>