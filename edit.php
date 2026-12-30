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

// Get all categories
$sql = "SELECT * FROM categories2";
$stmt = $pdo->prepare($sql);
$stmt->execute();

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $bookTitle = trim($_POST['bookTitle'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $publishedYear=trim($_POST['publishedYear']?? '');
    $categoryID = trim($_POST['categoryID'] ?? '');

    if ($bookTitle === '' || $author === '' || $publishedYear===''|| $categoryID === '') {

        $error = "All fields are required.";

    }elseif (!ctype_digit($publishedYear) || (int)$publishedYear < 1) {

        $error = "Published Year must be a positive number.";

    }else {

        $sql = "UPDATE books
                SET bookTitle = :bookTitle,
                    author = :author,
                    publishedYear=:publishedYear,
                    categoryID = :categoryID
                WHERE bookID = :bookID";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':bookTitle' => $bookTitle,
            ':author' => $author,
            ':publishedYear'=>$publishedYear,
            ':categoryID' => $categoryID,
            ':bookID' => $bookID
        ]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Edit Book</h1>

    <?php if ($error !== ''): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST"
          action="edit.php?id=<?php echo htmlspecialchars($bookID); ?>"
          class="form-grid">

        <label>Title:</label>

        <input type="text" name="bookTitle"
               value="<?php echo htmlspecialchars($book['bookTitle']); ?>"
               required>

        <label>Author:</label>

        <input type="text" name="author"
               value="<?php echo htmlspecialchars($book['author']); ?>" required>
        <label>Published Year:</label>
        <input type="Year" name="publishedYear" value="<?php echo htmlspecialchars($book['publishedYear']); ?>" required>
        <label>Category:</label>

        <select name="categoryID" required>

            <option value="">Select Category</option>

            <?php foreach ($categories as $category): ?>

                <option
                    value="<?php echo htmlspecialchars($category['categoryID']); ?>"
                    <?php echo ($category['categoryID'] == $book['categoryID']) ? 'selected' : ''; ?>
                >
                    <?php echo htmlspecialchars($category['categoryName']); ?>
                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit">Update Book</button>

    </form>

    <br>

    <a href="index.php">Back to All Books</a>

</div>

</body>
</html>
