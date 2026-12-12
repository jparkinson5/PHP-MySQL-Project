
<?php
function get_registered_products($customer_id) {
    global $db;
    $query = 'SELECT products.productCode, products.name, products.version
              FROM products
                INNER JOIN registrations ON products.productCode = registrations.productCode
              WHERE registrations.customerID = :customer_id
              ORDER BY products.name';
    $statement = $db->prepare($query);
    $statement->bindValue(':customer_id', $customer_id);
    $statement->execute();
    $products = $statement->fetchAll();
    $statement->closeCursor();
    return $products;
}

function add_incident($customer_id, $product_code, $title, $description) {
    global $db;
    $query = 'INSERT INTO incidents
                 (customerID, productCode, dateOpened, title, description)
              VALUES
                 (:customer_id, :product_code, NOW(), :title, :description)';
    $statement = $db->prepare($query);
    $statement->bindValue(':customer_id', $customer_id);
    $statement->bindValue(':product_code', $product_code);
    $statement->bindValue(':title', $title);
    $statement->bindValue(':description', $description);
    $statement->execute();
    $statement->closeCursor();
}
?>
