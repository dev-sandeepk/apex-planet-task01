
<?php
$name = "Sandeep Kumar";
$skills = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];

echo "<h1>Hello, World!</h1>";
echo "<h2>Welcome, $name</h2>";

echo "<h3>My Skills:</h3><ul>";

foreach ($skills as $skill) {
    echo "<li>" . htmlspecialchars($skill) . "</li>";
}

echo "</ul>";

echo "<p>PHP Version: " . phpversion() . "</p>";
?>
