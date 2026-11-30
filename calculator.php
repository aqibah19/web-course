<?php
// Coursework File 2: Basic PHP Syntax, Arithmetic Operators & Conditional Statements
$coursework_title = "Exercise 02: PHP Operators & Conditional Logic";

// Sample numerical data for operators
$num1 = 45;
$num2 = 15;

$sum = $num1 + $num2;
$difference = $num1 - $num2;
$product = $num1 * $num2;
$quotient = $num1 / $num2;
$modulus = $num1 % $num2;

// Student marks evaluation using if-else condition
$obtained_marks = 84;
$total_marks = 100;
$percentage = ($obtained_marks / $total_marks) * 100;
$grade = "";
$status = "";

if ($percentage >= 80) {
    $grade = "A+";
    $status = "Passed with Distinction";
} elseif ($percentage >= 70) {
    $grade = "A";
    $status = "Passed with Merit";
} elseif ($percentage >= 60) {
    $grade = "B";
    $status = "Passed";
} elseif ($percentage >= 50) {
    $grade = "C";
    $status = "Passed";
} else {
    $grade = "F";
    $status = "Failed";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $coursework_title; ?></title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 30px; }
        .box { background: #fff; max-width: 650px; margin: auto; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h1, h2 { color: #2c3e50; }
        h1 { border-bottom: 2px solid #3498db; padding-bottom: 10px; font-size: 20px; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0 25px 0; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #3498db; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .back { display: inline-block; margin-top: 15px; color: #3498db; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="box">
        <h1><?php echo $coursework_title; ?></h1>
        
        <h2>1. PHP Arithmetic Operations</h2>
        <p>Operating on values: <strong>$num1 = <?php echo $num1; ?></strong> and <strong>$num2 = <?php echo $num2; ?></strong></p>
        <table>
            <tr><th>Operation</th><th>Expression</th><th>Calculated Result</th></tr>
            <tr><td>Addition</td><td>$num1 + $num2</td><td><?php echo $sum; ?></td></tr>
            <tr><td>Subtraction</td><td>$num1 - $num2</td><td><?php echo $difference; ?></td></tr>
            <tr><td>Multiplication</td><td>$num1 * $num2</td><td><?php echo $product; ?></td></tr>
            <tr><td>Division</td><td>$num1 / $num2</td><td><?php echo $quotient; ?></td></tr>
            <tr><td>Modulus</td><td>$num1 % $num2</td><td><?php echo $modulus; ?></td></tr>
        </table>

        <h2>2. PHP Conditional Grading Logic</h2>
        <table>
            <tr><th>Obtained Marks</th><th>Total Marks</th><th>Percentage</th><th>Grade</th><th>Status</th></tr>
            <tr>
                <td><?php echo $obtained_marks; ?></td>
                <td><?php echo $total_marks; ?></td>
                <td><?php echo $percentage; ?>%</td>
                <td><strong><?php echo $grade; ?></strong></td>
                <td><?php echo $status; ?></td>
            </tr>
        </table>

        <a href="index.php" class="back">&larr; Back to Home</a>
    </div>
</body>
</html>
