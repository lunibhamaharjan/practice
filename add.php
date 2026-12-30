<?php
require __DIR__ . '/connect.php';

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

    if ($bookTitle === '' || $author === '' || $publishedYear==='' ||$categoryID === '') {

        $error = "All fields are required.";

    }  elseif (!ctype_digit($publishedYear) || (int)$publishedYear < 1) {

        $error = "Published Year must be a positive number.";

    } else {

        $sql = "INSERT INTO books
                (bookTitle, author, publishedYear, categoryID)
                VALUES
                (:bookTitle, :author, :publishedYear, :categoryID)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':bookTitle' => $bookTitle,
            ':author' => $author,
            ':publishedYear'=>$publishedYear,
            ':categoryID' => $categoryID
        ]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Add New Book</h1>

    <?php if ($error !== ''): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="add.php" class="form-grid">

        <label>Title:</label>
        <input type="text" name="bookTitle" required>

        <label>Author:</label>
        <input type="text" name="author" required>
        <label>Published Year</label>
        <input type="Year" name="publishedYear" required>
        <label>Category:</label>

        <select name="categoryID" required>

            <option value="">Select Category</option>

            <?php foreach ($categories as $category): ?>

                <option value="<?php echo htmlspecialchars($category['categoryID']); ?>">
                    <?php echo htmlspecialchars($category['categoryName']); ?>
                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit">Add Book</button>

    </form>

    <br>

    <a href="index.php">Back to All Books</a>

</div>

</body>
</html>
