
<?php
// PHP VARIABLES
$cafeName = "CONTACT MY CAFÉ";
$pageTitle = "Send Us a Message";
$year = date("Y");

// PHP FORM PROCESSING
$messageStatus = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // GET FORM DATA
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // CHECK IF ALL FIELDS ARE FILLED
    if ($name != "" && $email != "" && $message != "") {

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $messageStatus = "Thank you, " .
                htmlspecialchars($name) .
                "! Your message has been received.";
        } else {
            $messageStatus = "Please enter a valid email address.";
        }

    } else {
        $messageStatus = "Please fill in all the required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Café - Contact</title>

    <style>
        body {
            font-family: Arial;
            margin: 0;
            background: #FAF9F6;
        }

        header {
            background-color: #E6E6FA;
            padding: 20px;
            text-align: center;
        }

        nav {
            background-color: #FFE4B5;
            padding: 12px;
            text-align: center;
        }

        nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #8B4513;
            font-weight: bold;
        }

        nav a.active {
            text-decoration: underline;
        }

        /* CONTACT - GREEN */
        main {
            background-color: #E0FFE0;
            padding: 30px;
            margin: 20px;
            border-radius: 10px;
            border: 1px solid #90EE90;
        }

        form {
            max-width: 500px;
            margin: auto;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            background: #90EE90;
            padding: 12px;
            border: none;
            width: 100%;
            font-weight: bold;
            cursor: pointer;
            border-radius: 4px;
        }

        button:hover {
            background: #7CCD7C;
        }

        .message {
            text-align: center;
            font-weight: bold;
            color: #006400;
            margin: 15px;
        }

        footer {
            background-color: #FFDAB9;
            text-align: center;
            padding: 15px;
        }
    </style>
</head>

<body>

    <!-- PHP ECHO -->
    <header>
        <h1>☕ <?php echo $cafeName; ?></h1>
    </header>

    <!-- NAVIGATION -->
    <nav>
        <a href="index.php">HOME</a> |
        <a href="menu.php">MENU</a> |
        <a href="media.php">MEDIA</a> |
        <a href="contact.php" class="active">CONTACT</a>
    </nav>

    <main>

        <!-- PHP ECHO -->
        <h2><?php echo $pageTitle; ?></h2>

        <p>
            The Contact tab allows visitors to send
            messages or inquiries.
        </p>

        <!-- DISPLAY PHP MESSAGE -->
        <?php if ($messageStatus != "") { ?>
            <div class="message">
                <?php echo $messageStatus; ?>
            </div>
        <?php } ?>

        <!-- PHP CONTACT FORM -->
        <form method="POST" action="contact.php">

            <label>Full Name:</label>

            <input
                type="text"
                name="name"
                placeholder="Enter your full name"
                required>

            <label>Email:</label>

            <input
                type="email"
                name="email"
                placeholder="Enter your email"
                required>

            <label>Message:</label>

            <textarea
                name="message"
                rows="5"
                placeholder="Write your message here..."
                required></textarea>

            <button type="submit">SUBMIT</button>

        </form>

    </main>

    <!-- PHP DATE -->
    <footer>
        <p>
            © <?php echo $year; ?> My Café.
            All Rights Reserved.
        </p>
    </footer>

</body>
</html>
