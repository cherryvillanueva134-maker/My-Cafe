
<?php
// PHP VARIABLES
$cafeName = "MY CAFÉ MEDIA";
$pageTitle = "Watch & Visit Us";
$year = date("Y");

// MEDIA LINKS
$cafeVideo = "https://www.youtube.com/embed/cUwBQlARZUM";

$cafeMap = "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3925.5!2d123.9!3d10.3";

// PHP FUNCTION
function displayTitle($title) {
    echo $title;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Café - Media</title>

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

        /* MEDIA - LIGHT BLUE */
        main {
            background-color: #ADD8E6;
            padding: 30px;
            margin: 20px;
            border-radius: 10px;
            border: 2px dashed #4682B4;
        }

        iframe {
            width: 100%;
            height: 300px;
            border: none;
            margin-bottom: 20px;
            border-radius: 8px;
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
        <a href="media.php" class="active">MEDIA</a> |
        <a href="contact.php">CONTACT</a>
    </nav>

    <main>

        <!-- PHP FUNCTION -->
        <h2><?php displayTitle($pageTitle); ?></h2>

        <p>
            The Media tab displays embedded content
            like videos or maps.
        </p>

        <!-- PHP VIDEO LINK -->
        <h3>Our Café Tour Video</h3>

        <iframe
            src="<?php echo htmlspecialchars($cafeVideo); ?>"
            allowfullscreen>
        </iframe>

        <!-- PHP GOOGLE MAP LINK -->
        <h3>Find Our Location</h3>

        <iframe
            src="<?php echo htmlspecialchars($cafeMap); ?>"
            allowfullscreen>
        </iframe>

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
