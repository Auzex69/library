<?php
// ============================================
// students.php - Student Management
// Register, view, and delete students
// ============================================
require_once 'config.php';
checkLogin();

$success = '';
$error   = '';

// ---- Handle ADD Student ----
if (isset($_POST['add_student'])) {
    $student_id = trim($_POST['student_id']);
    $name       = trim($_POST['name']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);

    // Basic validation
    if (empty($student_id) || empty($name) || empty($email)) {
        $error = "Student ID, Name and Email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // Check if student_id already exists
        $check = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT id FROM students WHERE student_id='$student_id'"));
        if ($check) {
            $error = "Student ID '$student_id' already exists.";
        } else {
            $sql = "INSERT INTO students (student_id, name, email, phone)
                    VALUES ('$student_id', '$name', '$email', '$phone')";
            if (mysqli_query($conn, $sql)) {
                $success = "Student '$name' registered successfully!";
            } else {
                $error = "Error: " . mysqli_error($conn);
            }
        }
    }
}

// ---- Handle DELETE Student ----
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Check if student has any currently issued book
    $check = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) as cnt FROM issued_books WHERE student_id=$id AND status='issued'"));
    if ($check['cnt'] > 0) {
        $error = "Cannot delete! This student has books that are not returned yet.";
    } else {
        mysqli_query($conn, "DELETE FROM students WHERE id=$id");
        $success = "Student removed successfully!";
    }
}

// ---- Fetch all students ----
$students = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students - Library Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h2>🎓 Student Management</h2>
        <p>Register new students and manage existing ones.</p>
    </div>

    <!-- Alert Messages -->
    <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <?php if ($error):   ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

    <!-- Add Student Form -->
    <div class="card">
        <div class="card-header">
            <h3>➕ Register New Student</h3>
        </div>
        <form method="POST" action="students.php" class="form-grid">
            <div class="form-group">
                <label>Student ID *</label>
                <input type="text" name="student_id" placeholder="e.g. STU004" required>
            </div>
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="name" placeholder="e.g. Ravi Kumar" required>
            </div>
            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email" placeholder="e.g. ravi@example.com" required>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="e.g. 9876543210" maxlength="15">
            </div>
            <div class="form-actions">
                <button type="submit" name="add_student" class="btn btn-primary">Register Student</button>
            </div>
        </form>
    </div>

    <!-- Students Table -->
    <div class="card">
        <div class="card-header">
            <h3>👥 All Registered Students</h3>
            <span class="badge badge-blue"><?= mysqli_num_rows($students) ?> students</span>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Registered On</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($students) > 0): ?>
                        <?php while ($student = mysqli_fetch_assoc($students)): ?>
                        <tr>
                            <td><?= $student['id'] ?></td>
                            <td><strong><?= htmlspecialchars($student['student_id']) ?></strong></td>
                            <td><?= htmlspecialchars($student['name']) ?></td>
                            <td><?= htmlspecialchars($student['email']) ?></td>
                            <td><?= $student['phone'] ?: '—' ?></td>
                            <td><?= $student['registered_on'] ?></td>
                            <td>
                                <a href="students.php?delete=<?= $student['id'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Remove this student?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="no-data">No students registered yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
