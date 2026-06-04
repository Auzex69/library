<?php
// ============================================
// issue_return.php - Issue and Return Books
// ============================================
require_once 'config.php';
checkLogin();

$success = '';
$error   = '';

// ---- Handle ISSUE Book ----
if (isset($_POST['issue_book'])) {
    $book_id    = intval($_POST['book_id']);
    $student_id = intval($_POST['student_id']);
    $issue_date = $_POST['issue_date'];

    if (!$book_id || !$student_id || empty($issue_date)) {
        $error = "Please select a book, a student, and an issue date.";
    } else {
        // Check if book is available
        $book = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT available, title FROM books WHERE id=$book_id"));

        if (!$book) {
            $error = "Book not found.";
        } elseif ($book['available'] < 1) {
            $error = "Sorry, '{$book['title']}' is not available right now.";
        } else {
            // Check if student already has this book issued
            $already = mysqli_fetch_assoc(mysqli_query($conn,
                "SELECT id FROM issued_books
                 WHERE book_id=$book_id AND student_id=$student_id AND status='issued'"));
            if ($already) {
                $error = "This student has already borrowed this book.";
            } else {
                // Insert issue record
                $sql = "INSERT INTO issued_books (book_id, student_id, issue_date, status)
                        VALUES ($book_id, $student_id, '$issue_date', 'issued')";
                if (mysqli_query($conn, $sql)) {
                    // Decrease available count by 1
                    mysqli_query($conn, "UPDATE books SET available = available - 1 WHERE id=$book_id");
                    $success = "Book issued successfully!";
                } else {
                    $error = "Error issuing book.";
                }
            }
        }
    }
}

// ---- Handle RETURN Book ----
if (isset($_POST['return_book'])) {
    $issue_id   = intval($_POST['issue_id']);
    $return_date = $_POST['return_date'];

    if (!$issue_id || empty($return_date)) {
        $error = "Please select a record and a return date.";
    } else {
        // Get the book_id from the issued record
        $issued = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT book_id FROM issued_books WHERE id=$issue_id AND status='issued'"));

        if (!$issued) {
            $error = "Record not found or already returned.";
        } else {
            $book_id = $issued['book_id'];
            // Update issued_books: set return_date and status
            $sql = "UPDATE issued_books SET return_date='$return_date', status='returned' WHERE id=$issue_id";
            if (mysqli_query($conn, $sql)) {
                // Increase available count by 1
                mysqli_query($conn, "UPDATE books SET available = available + 1 WHERE id=$book_id");
                $success = "Book returned successfully!";
            } else {
                $error = "Error processing return.";
            }
        }
    }
}

// ---- Fetch all books (with availability for dropdown) ----
$all_books = mysqli_query($conn, "SELECT id, title, available FROM books ORDER BY title");

// ---- Fetch all students for dropdown ----
$all_students = mysqli_query($conn, "SELECT id, student_id, name FROM students ORDER BY name");

// ---- Fetch all issued records (not yet returned) ----
$issued_records = mysqli_query($conn,
    "SELECT ib.id, b.title, s.name, s.student_id as sid, ib.issue_date
     FROM issued_books ib
     JOIN books b ON ib.book_id = b.id
     JOIN students s ON ib.student_id = s.id
     WHERE ib.status = 'issued'
     ORDER BY ib.issue_date DESC"
);

// ---- Fetch full history (all records) ----
$all_records = mysqli_query($conn,
    "SELECT ib.id, b.title, s.name, s.student_id as sid, ib.issue_date, ib.return_date, ib.status
     FROM issued_books ib
     JOIN books b ON ib.book_id = b.id
     JOIN students s ON ib.student_id = s.id
     ORDER BY ib.created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue/Return - Library Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h2>📤 Issue & Return Books</h2>
        <p>Manage book loans and returns.</p>
    </div>

    <!-- Alert Messages -->
    <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <?php if ($error):   ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

    <!-- Two Forms Side-by-Side -->
    <div class="two-col-grid">

        <!-- Issue Book Form -->
        <div class="card">
            <div class="card-header">
                <h3>📤 Issue a Book</h3>
            </div>
            <form method="POST" action="issue_return.php">
                <div class="form-group">
                    <label>Select Book *</label>
                    <select name="book_id" required>
                        <option value="">-- Choose a Book --</option>
                        <?php
                        // Reset pointer to beginning
                        mysqli_data_seek($all_books, 0);
                        while ($book = mysqli_fetch_assoc($all_books)):
                        ?>
                            <option value="<?= $book['id'] ?>"
                                <?= $book['available'] < 1 ? 'disabled' : '' ?>>
                                <?= htmlspecialchars($book['title']) ?>
                                (Available: <?= $book['available'] ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Select Student *</label>
                    <select name="student_id" required>
                        <option value="">-- Choose a Student --</option>
                        <?php while ($student = mysqli_fetch_assoc($all_students)): ?>
                            <option value="<?= $student['id'] ?>">
                                <?= htmlspecialchars($student['student_id']) ?> -
                                <?= htmlspecialchars($student['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Issue Date *</label>
                    <input type="date" name="issue_date"
                           value="<?= date('Y-m-d') ?>" required>
                </div>
                <button type="submit" name="issue_book" class="btn btn-primary btn-full">Issue Book</button>
            </form>
        </div>

        <!-- Return Book Form -->
        <div class="card">
            <div class="card-header">
                <h3>📥 Return a Book</h3>
            </div>
            <form method="POST" action="issue_return.php">
                <div class="form-group">
                    <label>Select Issued Record *</label>
                    <select name="issue_id" required>
                        <option value="">-- Choose a Record --</option>
                        <?php
                        // Check if there are any issued records
                        if (mysqli_num_rows($issued_records) > 0):
                            while ($rec = mysqli_fetch_assoc($issued_records)):
                        ?>
                            <option value="<?= $rec['id'] ?>">
                                #<?= $rec['id'] ?> | <?= htmlspecialchars($rec['title']) ?>
                                → <?= htmlspecialchars($rec['name']) ?>
                                (<?= $rec['issue_date'] ?>)
                            </option>
                        <?php
                            endwhile;
                        else:
                        ?>
                            <option disabled>No books currently issued</option>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Return Date *</label>
                    <input type="date" name="return_date"
                           value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="form-group" style="padding:12px;background:#f0f9ff;border-radius:6px;font-size:13px;">
                    ℹ️ Returning a book will increase the available count automatically.
                </div>
                <button type="submit" name="return_book" class="btn btn-success btn-full">Return Book</button>
            </form>
        </div>
    </div>

    <!-- Full History Table -->
    <div class="card">
        <div class="card-header">
            <h3>📋 Complete Issue/Return History</h3>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Book Title</th>
                        <th>Student</th>
                        <th>Student ID</th>
                        <th>Issue Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($all_records) > 0): ?>
                        <?php while ($rec = mysqli_fetch_assoc($all_records)): ?>
                        <tr>
                            <td><?= $rec['id'] ?></td>
                            <td><?= htmlspecialchars($rec['title']) ?></td>
                            <td><?= htmlspecialchars($rec['name']) ?></td>
                            <td><?= htmlspecialchars($rec['sid']) ?></td>
                            <td><?= $rec['issue_date'] ?></td>
                            <td><?= $rec['return_date'] ?: '—' ?></td>
                            <td>
                                <span class="badge <?= $rec['status'] === 'issued' ? 'badge-orange' : 'badge-green' ?>">
                                    <?= ucfirst($rec['status']) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="no-data">No records found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
