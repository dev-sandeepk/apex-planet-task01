
<?php
$host = "localhost";
$dbname = "portfolio_db";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $name = trim($_POST["name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $subject = trim($_POST["subject"] ?? "");
        $message = trim($_POST["message"] ?? "");

        if (
            strlen($name) < 2 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            empty($subject) ||
            strlen($message) < 10
        ) {
            exit("Invalid form data. Please go back and try again.");
        }

        $sql = "INSERT INTO contacts (name, email, subject, message)
                VALUES (:name, :email, :subject, :message)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":name" => $name,
            ":email" => $email,
            ":subject" => $subject,
            ":message" => $message
        ]);

        echo "<h1>Message submitted successfully!</h1>";
        echo '<a href="index.html">Back to Portfolio</a>';
    } else {
        echo "Please submit the contact form.";
    }

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo "Database connection failed. Check your configuration.";
}
?>
