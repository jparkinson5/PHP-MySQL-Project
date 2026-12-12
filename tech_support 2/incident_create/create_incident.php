<?php include '../view/header.php'; ?>
<main>
    <h1>Create Incident</h1>

    <form action="." method="post" id="aligned">
        <input type="hidden" name="action" value="create_incident">
        <input type="hidden" name="customer_id"
               value="<?php echo htmlspecialchars($customer['customerID']); ?>">

        <label>Customer:</label>
        <?php echo htmlspecialchars($customer['firstName'] . ' ' . $customer['lastName']); ?><br>

        <label>Product:</label>
        <select name="product_code">
            <?php foreach ($products as $product) : ?>
            <option value="<?php echo htmlspecialchars($product['productCode']); ?>">
                <?php echo htmlspecialchars($product['name'] . ' ' . $product['version']); ?>
            </option>
            <?php endforeach; ?>
        </select><br>

        <label>Title:</label>
        <input type="text" name="title"><br>

        <label>Description:</label>
        <textarea name="description" rows="4" cols="30"></textarea><br>

        <label>&nbsp;</label>
        <input type="submit" value="Create Incident"><br>
    </form>
</main>
<?php include '../view/footer.php'; ?>
