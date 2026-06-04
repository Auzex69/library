<?php
// ============================================
// books.php - Book Management (Add, Edit, Delete, View)
// ============================================
require_once 'config.php';
checkLogin();

$success = '';
$error   = '';
$edit_book = null; // Will hold book data when editing

// ---- Handle ADD Book ----
if (isset($_POST['add_book'])) {
    $title    = trim($_POST['title']);
    $author   = trim($_POST['author']);
    $category = trim($_POST['category']);
    $quantity = intval($_POST['quantity']);

    if (empty($title) || empty($author) || empty($category) || $quantity < 1) {
        $error = "All fields are required and quantity must be at least 1.";
    } else {
        // available = quantity when first added
        $sql = "INSERT INTO books (title, author, category, quantity, available)
                VALUES ('$title', '$author', '$category', $quantity, $quantity)";
        if (mysqli_query($conn, $sql)) {
            $success = "Book '$title' added successfully!";
        } else {
            $error = "Error adding book: " . mysqli_error($conn);
        }
    }
}

// ---- Handle UPDATE Book ----
if (isset($_POST['update_book'])) {
    $id       = intval($_POST['book_id']);
    $title    = trim($_POST['title']);
    $author   = trim($_POST['author']);
    $category = trim($_POST['category']);
    $quantity = intval($_POST['quantity']);

    if (empty($title) || empty($author) || empty($category) || $quantity < 1) {
        $error = "All fields are required.";
    } else {
        $sql = "UPDATE books SET title='$title', author='$author',
                category='$category', quantity=$quantity WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            $success = "Book updated successfully!";
        } else {
            $error = "Error updating book.";
        }
    }
}

// ---- Handle DELETE Book ----
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Check if book is currently issued
    $check = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) as cnt FROM issued_books WHERE book_id=$id AND status='issued'"));
    if ($check['cnt'] > 0) {
        $error = "Cannot delete! This book is currently issued to a student.";
    } else {
        mysqli_query($conn, "DELETE FROM books WHERE id=$id");
        $success = "Book deleted successfully!";
    }
}

// ---- Load book for editing ----
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $edit_result = mysqli_query($conn, "SELECT * FROM books WHERE id=$id");
    $edit_book = mysqli_fetch_assoc($edit_result);
}

// ---- Fetch all books ----
$books = mysqli_query($conn, "SELECT * FROM books ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books - Library Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h2>📖 Book Management</h2>
        <p>Add, update or remove books from the library.</p>
    </div>

    <!-- Alert Messages -->
    <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <?php if ($error):   ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

    <!-- Add / Edit Book Form -->
    <div class="card">
        <div class="card-header">
            <h3><?= $edit_book ? '✏️ Edit Book' : '➕ Add New Book' ?></h3>
        </div>
        <form method="POST" action="books.php" class="form-grid">
            <?php if ($edit_book): ?>
                <!-- Hidden field to identify which book to update -->
                <input type="hidden" name="book_id" value="<?= $edit_book['id'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label>Book Title *</label>
                <input type="text" name="title" placeholder="e.g. Introduction to Algorithms"
                       value="<?= $edit_book ? htmlspecialchars($edit_book['title']) : '' ?>" required>
            </div>
            <div class="form-group">
                <label>Author *</label>
                <input type="text" name="author" placeholder="e.g. Thomas Cormen"
                       value="<?= $edit_book ? htmlspecialchars($edit_book['author']) : '' ?>" required>
            </div>
            <div class="form-group">
                <label>Category *</label>
                <input type="text" name="category" placeholder="e.g. Computer Science"
                       value="<?= $edit_book ? htmlspecialchars($edit_book['category']) : '' ?>" required>
            </div>
            <div class="form-group">
                <label>Quantity *</label>
                <input type="number" name="quantity" min="1" placeholder="e.g. 5"
                       value="<?= $edit_book ? $edit_book['quantity'] : '' ?>" required>
            </div>

            <div class="form-actions">
                <?php if ($edit_book): ?>
                    <button type="submit" name="update_book" class="btn btn-primary">Update Book</button>
                    <a href="books.php" class="btn btn-secondary">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_book" class="btn btn-primary">Add Book</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Books Table -->
    <div class="card">
        <div class="card-header">
            <h3>📚 All Books</h3>
            <span class="badge badge-blue"><?= mysqli_num_rows($books) ?> books</span>
        </div>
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
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($books) > 0): ?>
                        <?php while ($book = mysqli_fetch_assoc($books)): ?>
                        <tr>
                            <td><?= $book['id'] ?></td>
                            <td><strong><?= htmlspecialchars($book['title']) ?></strong></td>
                            <td><?= htmlspecialchars($book['author']) ?></td>
                            <td><span class="badge badge-blue"><?= htmlspecialchars($book['category']) ?></span></td>
                            <td><?= $book['quantity'] ?></td>
                            <td>
                                <span class="badge <?= $book['available'] > 0 ? 'badge-green' : 'badge-red' ?>">
                                    <?= $book['available'] ?>
                                </span>
                            </td>
                            <td class="action-btns">
                                <a href="books.php?edit=<?= $book['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="books.php?delete=<?= $book['id'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this book?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="no-data">No books found. Add some books above!</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
