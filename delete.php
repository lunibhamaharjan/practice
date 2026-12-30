<?php
require __DIR__ . '/connect.php';

$bookID = $_GET['id'] ?? '';

if (!ctype_digit((string)$bookID) || $bookID === '') {
    die("Invalid book ID.");
}

// Get book details
$sql = "SELECT * FROM books WHERE bookID = :bookID";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':bookID', $bookID);
$stmt->execute();

$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    die("Book not found.");
}

// Delete book after confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $sql = "DELETE FROM books WHERE bookID = :bookID";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':bookID', $bookID);
    $stmt->execute();

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Book</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Delete Book</h1>

    <p>
        Are you sure you want to delete
        <strong>
            <?php echo htmlspecialchars($book['bookTitle']); ?>
        </strong>?
    </p>

    <form method="POST"
          action="delete.php?id=<?php echo htmlspecialchars($bookID); ?>">

        <button type="submit">Delete Book</button>

        <a href="index.php">Cancel</a>

    </form>

</div>

</body>
</html>
