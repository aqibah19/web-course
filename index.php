<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Development Coursework - Week 1</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>Web Development Lab</h1>
        <p class="subtitle">Coursework Week 01 - PHP & XAMPP Environment</p>
        
        <div class="info-section">
            <h2>Server Status & PHP Output</h2>
            <?php
                $student_name = "Aqib";
                $course_code = "CS506 - Web Development";
                
                echo "<p><strong>Student Name:</strong> " . htmlspecialchars($student_name) . "</p>";
                echo "<p><strong>Course:</strong> " . htmlspecialchars($course_code) . "</p>";
                echo "<p><strong>Current Server Date:</strong> " . date("F d, Y") . "</p>";
                echo "<p><strong>Server Time:</strong> " . date("h:i:s A") . "</p>";
                echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
            ?>
        </div>
        
        <div class="actions">
            <a href="contact.html" class="btn">Open Feedback Form</a>
        </div>
    </div>
</body>
</html>
