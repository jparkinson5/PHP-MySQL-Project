<?php include '../view/header.php'; ?>
<main>
    <h1>Register Product</h1>

    <p><strong>Customer:</strong>
        <?php echo htmlspecialchars(
            $customer['firstName'] . ' ' . $customer['lastName']
        ); ?>
    </p>

    <form action="." method="post">
        <input type="hidden" name="action" value="register_product">

        <label>Product:</label>
        <select name="product_code">
            <?php foreach ($products as $product) : ?>
            <option value="<?php echo htmlspecialchars($product['productCode']); ?>">
                <?php echo htmlspecialchars(
                    $product['name'] . ' Version ' . $product['version']
                ); ?>
            </option>
            <?php endforeach; ?>
        </select>

        <input type="submit" value="Register Product">
    </form>

    <p>You are logged in as <?php echo htmlspecialchars($customer['email']); ?></p>

    <form action="." method="post">
        <input type="hidden" name="action" value="logout">
        <input type="submit" value="Logout">
    </form>
</main>
<?php include '../view/footer.php'; ?>
