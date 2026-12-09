<?php
    // connect with DB
    try {
        $pdo = require __DIR__ . '/../config/database.php';
    } catch (PDOException $e) {
        echo '<p style="color: red">Could not connect to the database.</p>';
        exit;
    }

    // form handler UNSAFE
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'unsafe_insert') {
        $pdo->exec(
            "INSERT INTO accounts (naam, email) VALUES ('{$_POST['naam']}', '{$_POST['email']}')"
        );
    }

    // form handler PREPARED STATEMENT
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'prepared_statement') {
        $statement = $pdo->prepare(
            'INSERT INTO accounts (naam, email) VALUES (?, ?)'
        );
        $statement->execute([$_POST['naam'], $_POST['email']]);
    }
    
    // form handler STORED PROCEDURE
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'stored_procedure') {
        $statement = $pdo->prepare(
            'CALL SP_maak_account(:naam, :email, @nieuw_id)'
        );
        $statement->execute(['naam' => $_POST['naam'],'email' => $_POST['email']]);
        $statement->closeCursor();

        $id = $pdo->query('SELECT @nieuw_id')->fetchColumn();
    }
?>


<!DOCTYPE html>
<html>
<head>
    <title>PHP demo page</title>
</head>
<body>
    <h2>php demo page</h2>

    <!-- form prepared statement -->
    <h3>Insert with prepared statement</h3>
    <form method="post">
        <input type="hidden" name="action" value="prepared_statement">

        <input type="text" name="naam" placeholder="naam">
        <input type="text" name="email" placeholder="email">
        <button type="submit">Add account</button>
    </form>

    <!-- form unsafe insert -->
    <h3>Unsafe insert</h3>
    <form method="post">
        <input type="hidden" name="action" value="unsafe_insert">

        <input type="text" name="naam" placeholder="naam">
        <input type="text" name="email" placeholder="email">
        <button type="submit">Add account</button>
    </form>

    <!-- form stored procedure -->
    <h3>Insert with stored procedure</h3>
    <form method="post">
        <input type="hidden" name="action" value="stored_procedure">

        <input type="text" name="naam" placeholder="naam">
        <input type="text" name="email" placeholder="email">
        <button type="submit">Add account</button>
    </form>

    <?php if (isset($id)): ?>
        <script>
            alert('Account toegevoegd met ID: <?= $id ?>');
        </script>
    <?php endif; ?>

</body>
</html>