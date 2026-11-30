<?php
// Coursework File 3: Form Handling, Request Methods & Data Processing in PHP
$message = "";
$processed = false;

$student_id = "";
$student_name = "";
$email = "";
$course = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = htmlspecialchars(trim($_POST["student_id"] ?? ""));
    $student_name = htmlspecialchars(trim($_POST["student_name"] ?? ""));
    $email = htmlspecialchars(trim($_POST["email"] ?? ""));
    $course = htmlspecialchars(trim($_POST["course"] ?? ""));

    if (!empty($student_id) && !empty($student_name)) {
        $processed = true;
        $message = "Form submitted and processed successfully on XAMPP server.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercise 03: PHP Form Processing</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 30px; }
        .box { background: #fff; max-width: 600px; margin: auto; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; border-bottom: 2px solid #2ecc71; padding-bottom: 10px; font-size: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: #333; }
        input[type="text"], input[type="email"], select { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        .btn { background: #2ecc71; color: white; padding: 10px 18px; border: none; border-radius: 4px; cursor: pointer; font-size: 15px; font-weight: bold; }
        .btn:hover { background: #27ae60; }
        .success-box { background: #eafaf1; border-left: 4px solid #2ecc71; padding: 15px; margin-top: 20px; border-radius: 4px; }
        .success-box p { margin: 5px 0; }
        .back { display: inline-block; margin-top: 20px; color: #3498db; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Exercise 03: Student Course Registration Form</h1>
        <p>This script processes client-side form input using the PHP <code>$_POST</code> superglobal array.</p>
        
        <form action="student_form.php" method="POST">
            <div class="form-group">
                <label for="student_id">Student ID:</label>
                <input type="text" id="student_id" name="student_id" placeholder="e.g. BC200401234" required>
            </div>

            <div class="form-group">
                <label for="student_name">Full Name:</label>
                <input type="text" id="student_name" name="student_name" placeholder="Enter student full name" required>
            </div>

            <div class="form-group">
                <label for="email">Student Email:</label>
                <input type="email" id="email" name="email" placeholder="student@example.com" required>
            </div>

            <div class="form-group">
                <label for="course">Registered Course:</label>
                <select id="course" name="course">
                    <option value="CS506 - Web Programming">CS506 - Web Programming</option>
                    <option value="CS403 - Database Management Systems">CS403 - Database Management Systems</option>
                    <option value="CS304 - Object Oriented Programming">CS304 - Object Oriented Programming</option>
                </select>
            </div>

            <button type="submit" class="btn">Submit Data to PHP</button>
        </form>

        <?php if ($processed): ?>
            <div class="success-box">
                <h3 style="margin-top:0; color:#27ae60;">PHP Server Response:</h3>
                <p><?php echo $message; ?></p>
                <hr style="border:none; border-top:1px solid #d4efdf; margin:10px 0;">
                <p><strong>Student ID:</strong> <?php echo $student_id; ?></p>
                <p><strong>Student Name:</strong> <?php echo $student_name; ?></p>
                <p><strong>Email Address:</strong> <?php echo $email; ?></p>
                <p><strong>Selected Course:</strong> <?php echo $course; ?></p>
            </div>
        <?php endif; ?>

        <a href="index.php" class="back">&larr; Back to Home</a>
    </div>
</body>
</html>
