<?php
require __DIR__ . '/connect.php';

// Get search, category and page values
$search = $_GET['search'] ?? '';
$categoryID = $_GET['categoryID'] ?? '';
$page = $_GET['page'] ?? 1;

// Validate page number
if (!ctype_digit((string)$page) || (int)$page < 1) {
    $page = 1;
}

$page = (int)$page;

// Number of books per page
$limit = 4;

// Build WHERE conditions
$where = [];
$params = [];

if ($search !== '') {
    $where[] = "books.bookTitle LIKE :search";
    $params[':search'] = "%" . $search . "%";
}

if ($categoryID !== '') {
    $where[] = "books.categoryID = :categoryID";
    $params[':categoryID'] = $categoryID;
}

// Combine WHERE conditions
$whereSQL = "";

if (count($where) > 0) {
    $whereSQL = "WHERE " . implode(" AND ", $where);
}

// Count total books
$sql = "SELECT COUNT(*)
        FROM books
        INNER JOIN categories2
        ON books.categoryID = categories2.categoryID
        $whereSQL";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}

$stmt->execute();

$totalBooks = $stmt->fetchColumn();

// Calculate total pages
$totalPages = ceil($totalBooks / $limit);
$totalPages = max(1, $totalPages);

// Prevent page exceeding total pages
if ($page > $totalPages) {
    $page = $totalPages;
}

// Calculate offset
$offset = ($page - 1) * $limit;

// Get books with category details
$sql = "SELECT
            books.bookID,
            books.bookTitle,
            books.author,
            books.publishedYear,
            categories2.categoryName
        FROM books
        INNER JOIN categories2
        ON books.categoryID = categories2.categoryID
        $whereSQL
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all categories2 for dropdown
$sql = "SELECT * FROM categories2";
$stmt = $pdo->prepare($sql);
$stmt->execute();

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Create pagination URLs
$previousUrl = "index.php?" . http_build_query([
    'search' => $search,
    'categoryID' => $categoryID,
    'page' => $page - 1
]);

$nextUrl = "index.php?" . http_build_query([
    'search' => $search,
    'categoryID' => $categoryID,
    'page' => $page + 1
]);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Library Management System</h1>

    <a href="add.php">Add New Book</a>

    <h2>Search and Filter Books</h2>

    <form method="GET" action="index.php" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search book by title"
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <select name="categoryID">

            <option value="">All categories</option>

            <?php foreach ($categories as $category): ?>

                <option
                    value="<?php echo htmlspecialchars($category['categoryID']); ?>"
                    <?php echo ($categoryID == $category['categoryID']) ? 'selected' : ''; ?>
                >
                    <?php echo htmlspecialchars($category['categoryName']); ?>
                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit">Search / Filter</button>

        <a href="index.php">Reset</a>

    </form>

    <h2>All Books</h2>

    <table>

        <tr>
            <th>Book ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Published Year</th>
            <th>Category</th>
            <th>Actions</th>
        </tr>

        <?php if (count($books) > 0): ?>

            <?php foreach ($books as $book): ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($book['bookID']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($book['bookTitle']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($book['author']); ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($book['publishedYear']) ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($book['categoryName']); ?>
                    </td>

                    <td>
                        <a href="edit.php?id=<?php echo htmlspecialchars($book['bookID']); ?>">
                            Edit
                        </a>

                        |

                        <a href="delete.php?id=<?php echo htmlspecialchars($book['bookID']); ?>">
                            Delete
                        </a>
                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="5">No books found.</td>
            </tr>

        <?php endif; ?>

    </table>

    <br>

    <!-- Pagination -->

    <div class="pagination">

        <?php if ($page > 1): ?>

            <a href="<?php echo htmlspecialchars($previousUrl); ?>">
                Previous
            </a>

        <?php endif; ?>

        <span class="active">
            Page <?php echo $page; ?> of <?php echo $totalPages; ?>
        </span>

        <?php if ($page < $totalPages): ?>

            <a href="<?php echo htmlspecialchars($nextUrl); ?>">
                Next
            </a>

        <?php endif; ?>

    </div>

</div>

</body>
</html>