
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Introduction</title>
</head>
<body>

    <h1>My First PHP Program</h1>

    <?php
        $name = "Sandeep Kumar";
        $course = "Computer Science and Engineering";
        $year = 2027;

        echo "<h2>Hello, World!</h2>";
        echo "<p>Name: " . $name . "</p>";
        echo "<p>Branch: " . $course . "</p>";
        echo "<p>Graduation Year: " . $year . "</p>";

        $numbers = array(10, 20, 30, 40, 50);

        echo "<h3>Array Elements</h3>";

        foreach ($numbers as $number) {
            echo $number . " ";
        }

        function calculateSum($a, $b) {
            return $a + $b;
        }

        echo "<p>Sum: " . calculateSum(10, 20) . "</p>";
    ?>

</body>
</html>
