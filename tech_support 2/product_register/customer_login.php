<?php include '../view/header.php'; ?>
<main>
    <h1>Customer Login</h1>

    <p>You must login before you can register a product.</p>

    <form action="." method="post">
        <input type="hidden" name="action" value="login">

        <label>Email:</label>
        <input type="text" name="email"
               value="<?php if (isset($email)) {
                   echo htmlspecialchars($email);
               } ?>">
        <input type="submit" value="Login">
    </form>

    <?php if (isset($error)) { ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>
</main>
<?php include '../view/footer.php'; ?>