<?php
$lifetime = 60 * 60 * 24 * 365 * 3; 
session_set_cookie_params($lifetime, '/');
session_start();

if (empty($_SESSION['cart12'])) {
    $_SESSION['cart12'] = array();
}

function process_action($action, $products) {
    switch ($action) {
        case 'add':
            $product_key = filter_input(INPUT_POST, 'productkey');
            $item_qty = filter_input(INPUT_POST, 'itemqty', FILTER_VALIDATE_INT);
            
            if (isset($products[$product_key]) && $item_qty > 0) {
                $product = $products[$product_key];
                if (isset($_SESSION['cart12'][$product_key])) {
                    $_SESSION['cart12'][$product_key]['qty'] += $item_qty;
                } else {
                    $_SESSION['cart12'][$product_key] = array(
                        'name' => $product['name'],
                        'cost' => $product['cost'],
                        'qty' => $item_qty
                    );
                }
                $_SESSION['cart12'][$product_key]['total'] = 
                    $_SESSION['cart12'][$product_key]['qty'] * $product['cost'];
            }
            break;
            
        case 'update':
            $new_qtys = filter_input(INPUT_POST, 'newqty', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
            if ($new_qtys !== NULL) {
                foreach ($new_qtys as $key => $qty) {
                    $qty = intval($qty);
                    if (isset($_SESSION['cart12'][$key])) {
                        if ($qty > 0) {
                            $_SESSION['cart12'][$key]['qty'] = $qty;
                            $_SESSION['cart12'][$key]['total'] = $qty * $_SESSION['cart12'][$key]['cost'];
                        } else {
                            unset($_SESSION['cart12'][$key]);
                        }
                    }
                }
            }
            break;
            
        case 'empty_cart':
            $_SESSION['cart12'] = array();
            break;
            
        case 'end_session':
            $_SESSION = array();
            session_destroy();
 
            $name = session_name();
            $expire = strtotime('-1 year');
            $params = session_get_cookie_params();
            setcookie($name, '', $expire, $params['path'], $params['domain'], 
                      $params['secure'], $params['httponly']);
            
            header('Location: .');
            exit();
    }
}

function get_cart_items() {
    return $_SESSION['cart12'];
}

function get_subtotal() {
    $subtotal = 0;
    if (isset($_SESSION['cart12'])) {
        foreach ($_SESSION['cart12'] as $item) {
            $subtotal += $item['total'];
        }
    }
    return $subtotal;
}
?>