
<?php
// PHP VARIABLES
$cafeName = "MY CAFÉ";
$tagline = "Your cozy place to relax.";
$year = date("Y");

// PHP ARRAY - CAFÉ MENU
$menu = [
    [
        "name" => "Coffee",
        "price" => 129,
        "description" => "Hot brewed coffee",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNSrB99qgRWWlsnY_BHx4wKOong3CbbmOgpR5ap7yi904zboWs08US9zU&s=10"
    ],
    [
        "name" => "Cake",
        "price" => 119,
        "description" => "Chocolate cake",
        "image" => "https://static.toiimg.com/thumb/53096885.cms?imgsize=1572013&width=800&height=800"
    ],
    [
        "name" => "Pasta",
        "price" => 150,
        "description" => "Creamy pasta",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRgOd64xpIjrhhW509GRosc3nkbV8WGVfUmJCIYCECB1A&s=10"
    ]
];

// PHP SEARCH FUNCTION
$search = $_GET['search'] ?? '';

$filteredMenu = array_filter($menu, function($item) use ($search) {
    return stripos($item['name'], $search) !== false;
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Café Website</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #FAF9F6;
        }

        header {
            background-color: #E6E6FA;
            padding: 20px;
            text-align: center;
            border-bottom: 3px solid #C8A2C8;
        }

        header h1 {
            margin: 0;
            font-size: 2.2em;
            color: #4B0082;
        }

        header p {
            color: #4B0082;
        }

        nav {
            background-color: #FFE4B5;
            padding: 12px;
            text-align: center;
            border-bottom: 2px solid #FFD700;
        }

        nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #8B4513;
            font-weight: bold;
            font-size: 1.1em;
        }

        nav a.active {
            text-decoration: underline;
        }

        .container {
            display: flex;
            padding: 20px;
            gap: 20px;
        }

        main {
            flex: 3;
            background-color: #FFB6C1;
            padding: 15px;
            border-radius: 10px;
        }

        section {
            background-color: white;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        section img {
            float: right;
            width: 70px;
            height: 70px;
        }

        article {
            background-color: #D2B48C;
            border: 2px solid #8B4513;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            color: #4B2E0F;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 10px;
        }

        table, th, td {
            border: 1px solid #8B4513;
        }

        th {
            background: #8B4513;
            color: white;
            padding: 8px;
        }

        td {
            padding: 8px;
            text-align: center;
        }

        .menu-img {
            width: 70px;
            height: 60px;
            object-fit: cover;
        }

        .video-box {
            background-color: #ADD8E6;
            padding: 20px;
            text-align: center;
            border: 2px dashed #4682B4;
            border-radius: 8px;
        }

        iframe {
            width: 100%;
            height: 200px;
            border: none;
            border-radius: 5px;
        }

        aside {
            flex: 1;
            background-color: #E0FFE0;
            padding: 15px;
            border-radius: 10px;
            border: 1px solid #90EE90;
        }

        input, select, button {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
            border-radius: 4px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        button {
            background: #90EE90;
            font-weight: bold;
            cursor: pointer;
        }

        footer {
            background-color: #FFDAB9;
            text-align: center;
            padding: 15px;
            border-top: 2px solid #FFA07A;
        }

        footer a {
            color: #8B4513;
            text-decoration: none;
            margin: 0 5px;
        }

        @media (max-width: 700px) {
            .container {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER WITH PHP ECHO -->
    <header>
        <h1>☕ <?php echo $cafeName; ?></h1>
        <p><?php echo $tagline; ?></p>
    </header>

    <!-- NAVIGATION -->
    <nav>
        <a href="index.php" class="active">HOME</a> |
        <a href="menu.php">MENU</a> |
        <a href="media.php">MEDIA</a> |
        <a href="contact.php">CONTACT</a>
    </nav>

    <div class="container">

        <main>

            <!-- WELCOME SECTION -->
            <section>
                <img src="https://cdn-icons-png.flaticon.com/512/924/924514.png"
                     alt="Coffee">

                <h1>Welcome to My Café!</h1>

                <p>
                    We serve delicious food and drinks made with love.
                    <br>
                    Enjoy your time with us.
                </p>
            </section>

            <!-- PHP DYNAMIC MENU -->
            <article>
                <h2>Our Bestsellers</h2>

                <table>
                    <tr>
                        <th>No.</th>
                        <th>Item</th>
                        <th>Price</th>
                        <th>Description</th>
                    </tr>

                    <?php
                    $number = 1;

                    foreach ($filteredMenu as $item) {
                    ?>

                    <tr>
                        <td><?php echo $number++; ?></td>

                        <td>
                            <img class="menu-img"
                                 src="<?php echo htmlspecialchars($item['image']); ?>"
                                 alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <br>
                            <?php echo htmlspecialchars($item['name']); ?>
                        </td>

                        <td>
                            ₱<?php echo number_format($item['price'], 2); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($item['description']); ?>
                        </td>
                    </tr>

                    <?php
                    }
                    ?>

                    <?php if (empty($filteredMenu)) { ?>
                    <tr>
                        <td colspan="4">No menu item found.</td>
                    </tr>
                    <?php } ?>

                </table>
            </article>

            <!-- VIDEO SECTION -->
            <div class="video-box">
                <h3>▶ Embedded Video / Map</h3>
                <p>Enjoy watching!</p>

                <iframe
                    src="https://www.youtube.com/embed/dQw4w9WgXcQ">
                </iframe>
            </div>

        </main>

        <!-- PHP SEARCH FORM -->
        <aside>
            <h3>Quick Search</h3>

            <form method="GET" action="index.php">

                <label>Search Menu:</label>

                <input
                    type="text"
                    name="search"
                    placeholder="Search coffee, cake, pasta..."
                    value="<?php echo htmlspecialchars($search); ?>">

                <button type="submit">SEARCH</button>

            </form>

            <p>Search for your favorite café items!</p>
        </aside>

    </div>

    <!-- FOOTER WITH PHP DATE -->
    <footer>
        <p>
            © <?php echo $year; ?> My Café.
            All Rights Reserved.
        </p>

        <p>
            <a href="#">Privacy Policy</a> |
            <a href="#">Terms of Use</a> |
            <a href="contact.php">Contact Us</a>
        </p>
    </footer>

</body>
</html>
