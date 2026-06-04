<?php
// ============================================
// search.php - Search Books by Title or Author
// ============================================
require_once 'config.php';
checkLogin();

$results  = null;
$keyword  = '';
$searched = false;

// Handle search form
if (isset($_POST['search']) || isset($_GET['q'])) {
    $keyword  = trim($_POST['keyword'] ?? $_GET['q'] ?? '');
    $searched = true;

    if (!empty($keyword)) {
        // Search in both title and author columns
        $safe_keyword = mysqli_real_escape_string($conn, $keyword);
        $sql = "SELECT * FROM books
                WHERE title LIKE '%$safe_keyword%'
                   OR author LIKE '%$safe_keyword%'
                ORDER BY title ASC";
        $results = mysqli_query($conn, $sql);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Books - Library Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h2>🔍 Search Books</h2>
        <p>Search by book title or author name.</p>
    </div>

    <!-- Search Form -->
    <div class="card">
        <form method="POST" action="search.php" class="search-form">
            <div class="search-bar">
                <input type="text"
                       name="keyword"
                       id="searchInput"
                       placeholder="Type book title or author name..."
                       value="<?= htmlspecialchars($keyword) ?>"
                       autocomplete="off"
                       autofocus>
                <button type="submit" name="search" class="btn btn-primary">Search</button>
                <?php if ($keyword): ?>
                    <a href="search.php" class="btn btn-secondary">Clear</a>
                <?php endif; ?>
            </div>
            <p class="search-hint">💡 Tip: You can search for partial words too. e.g. "algo" finds "Algorithms"</p>
        </form>
    </div>

    <!-- Search Results -->
    <?php if ($searched): ?>
    <div class="card">
        <div class="card-header">
            <h3>
                <?php if (!empty($keyword)): ?>
                    Results for: <em>"<?= htmlspecialchars($keyword) ?>"</em>
                <?php else: ?>
                    Please enter a keyword
                <?php endif; ?>
            </h3>
            <?php if ($results && mysqli_num_rows($results) > 0): ?>
                <span class="badge badge-green"><?= mysqli_num_rows($results) ?> found</span>
            <?php endif; ?>
        </div>

        <?php if (empty($keyword)): ?>
            <p class="no-data">Please enter a search keyword above.</p>
        <?php elseif ($results && mysqli_num_rows($results) > 0): ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Total Qty</th>
                            <th>Available</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($book = mysqli_fetch_assoc($results)): ?>
                        <tr>
                            <td><?= $book['id'] ?></td>
                            <td>
                                <!-- Highlight the matching keyword in the title -->
                                <strong>
                                <?php
                                // Simple highlight: wrap matching part in <mark>
                                echo preg_replace(
                                    '/(' . preg_quote(htmlspecialchars($keyword), '/') . ')/i',
                                    '<mark>$1</mark>',
                                    htmlspecialchars($book['title'])
                                );
                                ?>
                                </strong>
                            </td>
                            <td>
                                <?php
                                echo preg_replace(
                                    '/(' . preg_quote(htmlspecialchars($keyword), '/') . ')/i',
                                    '<mark>$1</mark>',
                                    htmlspecialchars($book['author'])
                                );
                                ?>
                            </td>
                            <td><span class="badge badge-blue"><?= htmlspecialchars($book['category']) ?></span></td>
                            <td><?= $book['quantity'] ?></td>
                            <td>
                                <span class="badge <?= $book['available'] > 0 ? 'badge-green' : 'badge-red' ?>">
                                    <?= $book['available'] ?>
                                </span>
                            </td>
                            <td>
                                <a href="books.php?edit=<?= $book['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="no-data">
                <p>😞 No books found matching <strong>"<?= htmlspecialchars($keyword) ?>"</strong></p>
                <p>Try a different keyword or <a href="books.php">add new books</a>.</p>
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Browse All Categories -->
    <?php if (!$searched): ?>
    <div class="card">
        <div class="card-header"><h3>📂 Browse by Category</h3></div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr><th>Category</th><th>Total Books</th><th>Available</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php
                    $categories = mysqli_query($conn,
                        "SELECT category, COUNT(*) as total, SUM(available) as avail
                         FROM books GROUP BY category ORDER BY category");
                    if (mysqli_num_rows($categories) > 0):
                        while ($cat = mysqli_fetch_assoc($categories)):
                    ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($cat['category']) ?></strong></td>
                        <td><?= $cat['total'] ?></td>
                        <td><?= $cat['avail'] ?></td>
                        <td>
                            <form method="POST" style="display:inline">
                                <input type="hidden" name="keyword" value="<?= htmlspecialchars($cat['category']) ?>">
                                <button type="submit" name="search" class="btn btn-sm">Browse</button>
                            </form>
                        </td>
                    </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                        <tr><td colspan="4" class="no-data">No books added yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
