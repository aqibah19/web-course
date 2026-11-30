<?php
// Coursework File 1: XAMPP Setup & Server Environment Verification
$course_title = "Web Programming - Assignment 01";
$student_name = "Aqib";
$server_software = $_SERVER['SERVER_SOFTWARE'] ?? "Apache/XAMPP";
$php_version = phpversion();
$current_time = date("l, F d, Y - h:i:s A");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $course_title; ?></title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 30px; }
        .box { background: #fff; max-width: 600px; margin: auto; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; font-size: 22px; }
        .info { background: #e8f4fc; padding: 15px; margin: 20px 0; border-left: 4px solid #3498db; border-radius: 4px; }
        .info p { margin: 6px 0; }
        .links { margin-top: 20px; padding: 15px; background: #fafafa; border-radius: 6px; }
        .links a { display: inline-block; margin: 8px 0; color: #3498db; text-decoration: none; font-weight: bold; }
        .links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="box">
        <h1><?php echo $course_title; ?></h1>
        <p><strong>Student Name:</strong> <?php echo $student_name; ?></p>
        
        <div class="info">
            <h3 style="margin-top:0;">XAMPP Environment Status:</h3>
            <p><strong>Server Software:</strong> <?php echo htmlspecialchars($server_software); ?></p>
            <p><strong>PHP Version:</strong> <?php echo $php_version; ?></p>
            <p><strong>Server Date & Time:</strong> <?php echo $current_time; ?></p>
        </div>

        <div class="links">
            <h3 style="margin-top:0;">This Week's Coursework Exercises:</h3>
            <p><a href="calculator.php">Exercise 02: PHP Arithmetic & Conditional Logic Calculator &rarr;</a></p>
            <p><a href="student_form.php">Exercise 03: Student Form Handling & Data Processing &rarr;</a></p>
        </div>
    </div>
</body>
</html>
