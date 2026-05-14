<?php
function getGradeStatus($grades) {
    if ($grades >= 50) {
        return '<span class="pass">PASS</span>';
    } else {
        return '<span class="fail">FAIL</span>';
    }
}

$students = [
    ["name" => "Aeden C.", "Grade" => 43, "Subject" => "Math"],
    ["name" => "Jesse", "Grade" => 76, "Subject" => "Science"],
    ["name" => "Marie", "Grade" => 92, "Subject" => "English"],
    ["name" => "Joe", "Grade" => 36, "Subject" => "History"]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week Two | Logic & Data Structures</title>
    <meta name="description" content="This is my submission for Lab 1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Student Grades</h1>
</header>
<main>
    <section class="student-grid">
        <?php if (empty($students)): ?>
            <p>No students available.</p>
        <?php else: ?>
            <?php foreach ($students as $student): ?>
                <div class="student-card">
                    <h3><?php echo htmlspecialchars($student['name']); ?></h3>
                    <p class="subject">Subject: <?php echo htmlspecialchars($student['Subject']); ?></p>
                    <p class="grade">Grade: <?php echo htmlspecialchars($student['Grade']); ?></p>
                    <p class="status">Status: <?php echo getGradeStatus($student['Grade']); ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</main>
<footer>
    <p>&copy; <?php echo date("Y"); ?></p>
    <p>Total Students Evaluated: <?php echo count($students); ?></p>
    <p>Report generated: <?php echo date("Y-m-d H:i:s"); ?></p>
</footer>
</body>
</html>