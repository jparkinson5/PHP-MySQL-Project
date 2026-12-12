<?php
require('../model/database.php');
require('../model/customer_db.php');
require('../model/incident_db.php');

$action = filter_input(INPUT_POST, 'action');
if ($action === NULL) {
    $action = filter_input(INPUT_GET, 'action');
    if ($action === NULL) {
        $action = 'get_customer';
    }
}

if ($action == 'get_customer') {
    $email = filter_input(INPUT_POST, 'email');

    if ($email === NULL) {
        $email = '';
        include('get_customer.php');
    } else if (empty($email)) {
        $error = "You must enter the customer's email address.";
        include('../errors/error.php');
    } else {
        $customer = get_customer_by_email($email);

        if ($customer === FALSE) {
            $error = 'No customer was found with that email address.';
            include('../errors/error.php');
        } else {
            $products = get_registered_products($customer['customerID']);

            if (empty($products)) {
                $error = 'This customer has not registered any products.';
                include('../errors/error.php');
            } else {
                include('create_incident.php');
            }
        }
    }

} else if ($action == 'create_incident') {
    $customer_id = filter_input(INPUT_POST, 'customer_id',
            FILTER_VALIDATE_INT);
    $product_code = filter_input(INPUT_POST, 'product_code');
    $title = filter_input(INPUT_POST, 'title');
    $description = filter_input(INPUT_POST, 'description');

    if ($customer_id === NULL || $customer_id === FALSE ||
        empty($product_code) || empty($title) || empty($description)) {
        $error = 'Invalid incident data. Check all fields and try again.';
        include('../errors/error.php');
    } else {
        add_incident($customer_id, $product_code, $title, $description);
        include('incident_added.php');
    }
}
?>
