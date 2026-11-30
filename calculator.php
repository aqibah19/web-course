<!DOCTYPE html>
<html>
<body>
    <h1>Simple Math in PHP</h1>
    <?php
        $num1 = 20;
        $num2 = 10;
        
        $sum = $num1 + $num2;
        $sub = $num1 - $num2;
        $mul = $num1 * $num2;
        $div = $num1 / $num2;

        echo "<p>Addition: $num1 + $num2 = $sum</p>";
        echo "<p>Subtraction: $num1 - $num2 = $sub</p>";
        echo "<p>Multiplication: $num1 * $num2 = $mul</p>";
        echo "<p>Division: $num1 / $num2 = $div</p>";
    ?>
</body>
</html>
