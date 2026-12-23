<?php

require 'connect.php';

$title = '';
$pages = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['title'] ?? '');
    $pages = trim($_POST['pages'] ?? '');

    if ($title == '' || !is_numeric($pages) || $pages > 5000) {

        $error = 'Please enter valid pages below 5000.';

    } else {

        $stmt = $pdo->prepare(
            'INSERT INTO exam_books (Title, Pages)
             VALUES (?, ?)'
        );

        $stmt->execute([$title, $pages]);

        header('Location: index.php');
        exit;
    }
}


?>

<h2>Add New Product</h2>

<?php if ($error): ?>

    <p class="error">
        <?= htmlspecialchars($error) ?>
    </p>

<?php endif; ?>

<form method="post">

    <label>Book Name:</label>

    <input
        type="text"
        name="title"
        value="<?= htmlspecialchars($title) ?>"
        required
    >

    <label>Pages:</label>

    <input
        type="number"
        name="pages"
        value="<?= htmlspecialchars($pages) ?>"
        required
    >

    <button type="submit">Add Book</button>

</form>

<a href="index.php">Back to Home Page</a>