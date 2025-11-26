<?php
// Database configuration
$host = 'localhost';  //enter your RDS endpoint here
$dbname = 'my_website';
$username = 'your_username';  // Change this
$password = 'your_password';  // Change this

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    
    // Basic validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }
    
    if (empty($message)) {
        $errors[] = "Message is required";
    }
    
    // If no errors, save to database
    if (empty($errors)) {
        try {
            // Create PDO connection
            $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Prepare SQL statement
            $stmt = $pdo->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
            
            // Execute the statement
            $stmt->execute([$name, $email, $message]);
            
            // Redirect back with success message
            header('Location: index.html?success=1');
            exit;
            
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    } else {
        // Display errors
        foreach ($errors as $error) {
            echo "<div class='error'>$error</div>";
        }
        echo "<a href='index.html'>Go back</a>";
    }
} else {
    // If someone tries to access directly, redirect to form
    header('Location: index.html');
    exit;
}
?>