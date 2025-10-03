<?php

require_once('cart.php');
require_once('products.php');

$action = filter_input(INPUT_POST, 'action');
if ($action === NULL) {
    $action = filter_input(INPUT_GET, 'action');
    if ($action === NULL) {
        $action = 'show_cart';
    }
}

process_action($action, $products);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Guitar Shop</title>
    <link rel="stylesheet" type="text/css" href="main.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>My Guitar Shop</h1>
        </header>
        
        <main>
            <?php 
            switch ($action) {
                case 'show_add_item':
                    include('add_item_view.php');
                    break;
                case 'show_cart':
                default:
                    include('cart_view.php');
                    break;
            }
            ?>
        </main>
    </div>
</body>
</html>