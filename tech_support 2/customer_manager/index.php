<?php
require('../model/database.php');
require('../model/customer_db.php');
require('../model/country_db.php');

$action = filter_input(INPUT_POST, 'action');
if ($action === NULL) {
    $action = filter_input(INPUT_GET, 'action');
    if ($action === NULL) {
        $action = 'search_customers';
    }
}

if ($action == 'search_customers') {
    $last_name = filter_input(INPUT_POST, 'last_name');
    if ($last_name === NULL) {
        $last_name = '';
    }

    // Get customer data
    $customers = get_customers_by_last_name($last_name);

    // Display the customer search page
    include('customer_search.php');

} else if ($action == 'select_customer') {
    $customer_id = filter_input(INPUT_POST, 'customer_id',
            FILTER_VALIDATE_INT);

    // Get customer data
    $customer = get_customer($customer_id);
    
    // Get countries
    $countries = get_countries();

    // Display the customer data
    include('customer_view.php');

} else if ($action == 'update_customer') {
    $customer_id = filter_input(INPUT_POST, 'customer_id',
            FILTER_VALIDATE_INT);
    $first_name = filter_input(INPUT_POST, 'first_name');
    $last_name = filter_input(INPUT_POST, 'last_name');
    $address = filter_input(INPUT_POST, 'address');
    $city = filter_input(INPUT_POST, 'city');
    $state = filter_input(INPUT_POST, 'state');
    $postal_code = filter_input(INPUT_POST, 'postal_code');
    $country_code = filter_input(INPUT_POST, 'country_code');
    $phone = filter_input(INPUT_POST, 'phone');
    $email = filter_input(INPUT_POST, 'email');
    $password = filter_input(INPUT_POST, 'password');

    // Validate the inputs
    if (empty($first_name) || empty($last_name) ||
        empty($address) || empty($city) || empty($state) ||
        empty($postal_code) || empty($country_code) ||
        empty($phone) || empty($email) || empty($password) ||
        $customer_id === FALSE || $customer_id === NULL) {
        $error = "Invalid customer data. Check all fields and try again.";
        include('../errors/error.php');
    } else {
        update_customer($customer_id, $first_name, $last_name,
                $address, $city, $state, $postal_code,
                $country_code, $phone, $email, $password);
        header("Location: .");
    }
}
?>