<?php
// ============================================
// navbar.php - Navigation Bar (included on all pages)
// ============================================

// Get current page name for active link highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar">
    <div class="nav-brand">
        📚 LibraryMS
    </div>
    <ul class="nav-links">
        <li>
            <a href="dashboard.php" class="<?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
                🏠 Dashboard
            </a>
        </li>
        <li>
            <a href="books.php" class="<?= $current_page === 'books.php' ? 'active' : '' ?>">
                📖 Books
            </a>
        </li>
        <li>
            <a href="students.php" class="<?= $current_page === 'students.php' ? 'active' : '' ?>">
                🎓 Students
            </a>
        </li>
        <li>
            <a href="issue_return.php" class="<?= $current_page === 'issue_return.php' ? 'active' : '' ?>">
                📤 Issue/Return
            </a>
        </li>
        <li>
            <a href="search.php" class="<?= $current_page === 'search.php' ? 'active' : '' ?>">
                🔍 Search
            </a>
        </li>
    </ul>
    <div class="nav-right">
        <span class="nav-user">👤 <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></span>
        <a href="logout.php" class="btn btn-logout">Logout</a>
    </div>
</nav>
