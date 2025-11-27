<!DOCTYPE html>
<html>
<head>
    <title>My First PHP Site</title>
</head>
<body>
    <h1>Welcome to My PHP Site</h1>
    
    <?php
    // Basic PHP code
    echo "<p>Current date: " . date('Y-m-d H:i:s') . "</p>";
    
    // Variables
    $name = "Harsh Mahto";
    $age = 20;
    
    echo "<p>Name: $name</p>";
    echo "<p>Age: $age</p>";
    
    // Simple calculation
    $birthYear = 2025 - $age;
    echo "<p>You were born in: $birthYear</p>";
    
    
    ?>
</body>
</html>