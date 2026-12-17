
<?php
$host = "localhost";
$dbname = "portfolio_db";
$username = "root";
$password = "";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$message = trim($_POST["message"] ?? "");

if ($name === "" || $email === "" || $message === "") {
    exit("Please fill in all fields.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Please enter a valid email address.");
}

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );

    $sql = "INSERT INTO contacts (name, email, message)
            VALUES (:name, :email, :message)";

    $statement = $pdo->prepare($sql);

    $statement->execute([
        ":name" => $name,
        ":email" => $email,
        ":message" => $message
    ]);

    echo "<h2>Message submitted successfully!</h2>";
    echo '<a href="index.html">Return to Portfolio</a>';

} catch (PDOException $error) {
    http_response_code(500);
    echo "Database connection or submission failed.";
}
?>
