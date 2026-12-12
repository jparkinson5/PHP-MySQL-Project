<?php
require('../model/database_oo.php');
require('../model/technician.php');
require('../model/technician_db_oo.php');

$action = filter_input(INPUT_POST, 'action');
if ($action === NULL) {
    $action = filter_input(INPUT_GET, 'action');
    if ($action === NULL) {
        $action = 'list_technicians';
    }
}

if ($action == 'list_technicians') {
    // Get technician data
    $technicians = TechnicianDB::getTechnicians();

    // Display the technician list
    include('technician_list.php');

} else if ($action == 'delete_technician') {
    $technician_id = filter_input(INPUT_POST, 'technician_id');
    TechnicianDB::deleteTechnician($technician_id);
    header("Location: .");

} else if ($action == 'show_add_form') {
    include('technician_add.php');

} else if ($action == 'add_technician') {
    $first_name = filter_input(INPUT_POST, 'first_name');
    $last_name = filter_input(INPUT_POST, 'last_name');
    $email = filter_input(INPUT_POST, 'email');
    $phone = filter_input(INPUT_POST, 'phone');
    $password = filter_input(INPUT_POST, 'password');

    // Validate the inputs
    if (empty($first_name) || empty($last_name) ||
        empty($email) || empty($phone) || empty($password)) {
        $error = "A required field was not entered.";
        include('../errors/error.php');
    } else {
        $technician = new Technician(
            0, $first_name, $last_name, $email, $phone, $password
        );

        TechnicianDB::addTechnician($technician);
        header("Location: .");
    }
}
?>