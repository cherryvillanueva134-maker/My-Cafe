
<?php
// PHP VARIABLES
$cafeName = "MY CAFÉ MENU";
$pageTitle = "Food & Drinks List";
$year = date("Y");

// PHP ARRAY - MENU ITEMS
$menu = [
    [
        "name" => "Americano",
        "price" => 129,
        "description" => "Strong black coffee",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRZdAEbjgdexJ3JjAlHrhQF7LDrg8itBTLCZpUrRTTsXg&s=10"
    ],
    [
        "name" => "Cappuccino",
        "price" => 149,
        "description" => "Coffee with milk foam",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRDzc4m4Tt86MoygfMTTFPSdc85eoE6S3wllItLyBk8Ng&s=10"
    ],
    [
        "name" => "Iced Latte",
        "price" => 120,
        "description" => "Cold coffee with milk",
        "image" => "https://images.immediate.co.uk/production/volatile/sites/30/2020/08/iced-latte-30188f7.jpg?quality=90&resize=440,400"
    ],
    [
        "name" => "Chocolate Cake",
        "price" => 119,
        "description" => "Rich chocolate cake",
        "image" => "https://media.istockphoto.com/id/1296474411/photo/piece-of-sachertorte-sachr-cake-on-white-plate-top-view-copy-space.jpg?s=612x612&w=0&k=20&c=78CrIdPQUiJvdKSuXXLIYNwpEg5DBJ8WKsTJncDZJhQ="
    ],
    [
        "name" => "Cheese Cake",
        "price" => 130,
        "description" => "Creamy cheesecake",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTk0JjZLalb_674SZvcr3q-enQ4RhWjB_RbR-DX0IM4xQ&s=10"
    ],
    [
        "name" => "Creamy Pasta",
        "price" => 150,
        "description" => "Pasta with white sauce",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTbgOEO7BSKlIwegpmxvPd9pfb6hAK_iwCLmee-TKuMZA&s=10"
    ]
];

// PHP SEARCH
$search = $_GET['search'] ?? '';

$filteredMenu = array_filter($menu, function($item) use ($search) {
    return stripos($item['name'], $search) !== false;
});
?>

