<?php
$studentName = "";
$rollNumber = "";
$course = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentName = trim($_POST["student_name"] ?? "");
    $rollNumber = trim($_POST["roll_number"] ?? "");
    $course = trim($_POST["course"] ?? "");

    if ($studentName !== "" && $rollNumber !== "" && $course !== "") {
        $message = "Student information submitted successfully!";
    } else {
        $message = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <h1>Student Information System</h1>
        <p class="intro">Enter your details in the form below.</p>

        <?php if ($message !== ""): ?>
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <form id="studentForm" method="POST" action="">
            <label for="student_name">Student Name</label>
            <input type="text" id="student_name" name="student_name"
                   value="<?php echo htmlspecialchars($studentName); ?>"
                   placeholder="Enter your name">

            <label for="roll_number">Roll Number</label>
            <input type="text" id="roll_number" name="roll_number"
                   value="<?php echo htmlspecialchars($rollNumber); ?>"
                   placeholder="Enter your roll number">

            <label for="course">Course</label>
            <select id="course" name="course">
                <option value="">Select a course</option>
                <option value="Web Development" <?php if ($course == "Web Development") echo "selected"; ?>>Web Development</option>
                <option value="Programming Fundamentals" <?php if ($course == "Programming Fundamentals") echo "selected"; ?>>Programming Fundamentals</option>
                <option value="Database Systems" <?php if ($course == "Database Systems") echo "selected"; ?>>Database Systems</option>
            </select>

            <button type="submit">Submit Information</button>
        </form>

        <?php if ($message !== "" && $studentName !== "" && $rollNumber !== "" && $course !== ""): ?>
            <section class="result">
                <h2>Submitted Details</h2>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($studentName); ?></p>
                <p><strong>Roll Number:</strong> <?php echo htmlspecialchars($rollNumber); ?></p>
                <p><strong>Course:</strong> <?php echo htmlspecialchars($course); ?></p>
            </section>
        <?php endif; ?>
    </main>

    <script src="script.js"></script>
</body>
</html>
