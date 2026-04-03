<?php
// Database credentials
$host = "localhost";
$dbname = "pu_admissions";
$username = "root";
$password = ""; // Replace with your MySQL password if any

try {
    // Connect using PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Set error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = $_POST['name'];
        $marks = $_POST['marks'];

        // Prepare the SQL query with placeholders
        $stmt = $pdo->prepare("INSERT INTO students (name, matric_marks) VALUES (:name, :marks)");

        // Bind actual values to the placeholders
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':marks', $marks, PDO::PARAM_INT);

        // Execute the statement
        if ($stmt->execute()) {
            // Redirect back to form with success message
            header("Location: admission_form.php?success=1");
            exit;
        }
    }
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
}
?>