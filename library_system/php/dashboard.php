<?php
// ============================================
// dashboard.php - Admin Dashboard
// Shows counts of books, students, issued books
// ============================================
require_once 'config.php';
checkLogin(); // Redirect to login if not logged in

// Count total books
$total_books = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM books"))['cnt'];

// Count total students
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM students"))['cnt'];

// Count currently issued books (not yet returned)
$issued_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM issued_books WHERE status='issued'"))['cnt'];

// Count total available books (sum of available column)
$available_books = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(available) as cnt FROM books"))['cnt'];

// Get 5 most recently issued books for activity table
$recent_issues = mysqli_query($conn,
    "SELECT ib.id, b.title, s.name, s.student_id, ib.issue_date, ib.status
     FROM issued_books ib
     JOIN books b ON ib.book_id = b.id
     JOIN students s ON ib.student_id = s.id
     ORDER BY ib.created_at DESC LIMIT 5"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Library Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h2>📊 Dashboard</h2>
        <p>Welcome back, <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong>!</p>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-icon">📚</div>
            <div class="stat-info">
                <h3><?= $total_books ?></h3>
                <p>Total Books</p>
            </div>
        </div>
        <div class="stat-card green">
            <div class="stat-icon">🎓</div>
            <div class="stat-info">
                <h3><?= $total_students ?></h3>
                <p>Registered Students</p>
            </div>
        </div>
        <div class="stat-card orange">
            <div class="stat-icon">📤</div>
            <div class="stat-info">
                <h3><?= $issued_count ?></h3>
                <p>Books Issued</p>
            </div>
        </div>
        <div class="stat-card teal">
            <div class="stat-icon">✅</div>
            <div class="stat-info">
                <h3><?= $available_books ?></h3>
                <p>Books Available</p>
            </div>
        </div>
    </div>

    <!-- Recent Activity Table -->
    <div class="card">
        <div class="card-header">
            <h3>📋 Recent Issue Activity</h3>
            <a href="issue_return.php" class="btn btn-sm">View All</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Book Title</th>
                        <th>Student Name</th>
                        <th>Student ID</th>
                        <th>Issue Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($recent_issues) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($recent_issues)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['student_id']) ?></td>
                            <td><?= $row['issue_date'] ?></td>
                            <td>
                                <span class="badge <?= $row['status'] === 'issued' ? 'badge-orange' : 'badge-green' ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="no-data">No activity yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="quick-links">
        <h3>⚡ Quick Actions</h3>
        <div class="quick-grid">
            <a href="books.php" class="quick-card">➕ Add New Book</a>
            <a href="students.php" class="quick-card">👤 Register Student</a>
            <a href="issue_return.php" class="quick-card">📤 Issue a Book</a>
            <a href="search.php" class="quick-card">🔍 Search Books</a>
        </div>
    </div>
</div>

</body>
</html>
