<?php
session_start();

require('../model/database.php');
require('../model/customer_db.php');
require('../model/product_db.php');
require('../model/registration_db.php');

$action = filter_input(INPUT_POST, 'action');
if ($action === NULL) {
    $action = filter_input(INPUT_GET, 'action');
    if ($action === NULL) {
        $action = 'customer_login';
    }
}

if ($action == 'customer_login') {
    if (isset($_SESSION['customer'])) {
        $customer = $_SESSION['customer'];
        $products = get_products();
        include('product_select.php');
    } else {
        include('customer_login.php');
    }
} else if ($action == 'login') {
    $email = filter_input(INPUT_POST, 'email');

    if (empty($email)) {
        $error = "You must enter an email address.";
        include('customer_login.php');
    } else {
        $customer = get_customer_by_email($email);

        if ($customer === FALSE) {
            $error = "No customer found with this email address.";
            include('customer_login.php');
        } else {
            $_SESSION['customer'] = $customer;
            $products = get_products();
            include('product_select.php');
        }
    }
} else if ($action == 'register_product') {
    $product_code = filter_input(INPUT_POST, 'product_code');

    if (!isset($_SESSION['customer'])) {
        include('customer_login.php');
    } else if (empty($product_code)) {
        $error = "Invalid product data. Check all fields and try again.";
        include('../errors/error.php');
    } else {
        $customer = $_SESSION['customer'];
        $customer_id = $customer['customerID'];
        register_product($customer_id, $product_code);
        $product = get_product($product_code);
        include('product_register.php');
    }
} else if ($action == 'logout') {
    $_SESSION = [];
    session_destroy();
    include('customer_login.php');
}
?>
