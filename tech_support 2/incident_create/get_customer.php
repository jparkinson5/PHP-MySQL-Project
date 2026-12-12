<?php include '../view/header.php'; ?>
<main>
    <h1>Get Customer</h1>

    <p>You must enter the customer's email address to select the customer.</p>

    <form action="." method="post">
        <input type="hidden" name="action" value="get_customer">

        <label>Email:</label>
        <input type="text" name="email">
        <input type="submit" value="Get Customer">
    </form>
</main>
<?php include '../view/footer.php'; ?>
