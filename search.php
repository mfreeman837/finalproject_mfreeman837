<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Search Results</title>

    <link rel="stylesheet" href="styles/main.css">
</head>
<body>

<?php
$host = "localhost";
$username = "root";
$password = "mysql";
$database = "student_directory";

// Connect it up
$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("<p>Connection failed: " . $conn->connect_error . "</p>");
}

$lastname = $_POST['lastname'] ?? '';

// Sanitize
if (!$lastname) {
    echo "<p>No search term provided.</p>";
    exit;
}

// Prepare and run student search
$search = $conn->prepare("CALL search_students(?)");
$search->bind_param("s", $lastname);
$search->execute();
$result = $search->get_result();

// See what we got
$students = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}
?>

<!-- Tada -->
<h1>Search Results</h1>
<p><a href="index.php">Return to Home Page</a></p>

<!-- Formatting fun -->
<?php if (empty($students)) : ?>
    <p>No students found.</p>

<?php else : ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Student ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
        </tr>

        <?php foreach ($students as $student): ?>
            <tr>
                <td><?= htmlspecialchars($student['id']) ?></td>
                <td><?= htmlspecialchars($student['first_name']) ?></td>
                <td><?= htmlspecialchars($student['last_name']) ?></td>
                <td><?= htmlspecialchars($student['email']) ?></td>
            </tr>
        <?php endforeach; ?>

    </table>

<?php endif; ?>
</body>
</html>
