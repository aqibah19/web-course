<!DOCTYPE html>
<html>
<body>
    <h1>Student Information</h1>
    <?php
        $student_name = "Aqib";
        $course = "Web Programming";
        $marks = 85;

        echo "<p>Student Name: $student_name</p>";
        echo "<p>Course: $course</p>";
        echo "<p>Marks: $marks</p>";

        if ($marks >= 50) {
            echo "<p>Status: Passed</p>";
        } else {
            echo "<p>Status: Failed</p>";
        }
    ?>
</body>
</html>
