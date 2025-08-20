<!DOCTYPE html>
<html>
<head>
    <title>PHP Form Validation</title>
</head>
<body>

<?php
$username = $age = $password = $email = $url = $comments = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Username: only letters
    if (empty($_POST["username"])) {
        $errors[] = "Username is required.";
    } elseif (!preg_match("/^[a-zA-Z ]*$/", $_POST["username"])) {
        $errors[] = "Only letters and spaces allowed in username.";
    } else {
        $username = htmlspecialchars($_POST["username"]);
    }

    // Age: number between 1 and 120
    if (empty($_POST["age"])) {
        $errors[] = "Age is required.";
    } elseif (!filter_var($_POST["age"], FILTER_VALIDATE_INT) || $_POST["age"] <= 0 || $_POST["age"] > 120) {
        $errors[] = "Enter a valid age between 1 and 120.";
    } else {
        $age = htmlspecialchars($_POST["age"]);
    }

    // Password: minimum 6 characters
    if (empty($_POST["password"])) {
        $errors[] = "Password is required.";
    } elseif (strlen($_POST["password"]) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    } else {
        $password = htmlspecialchars($_POST["password"]);
    }

    // Email: valid format
    if (empty($_POST["email"])) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } else {
        $email = htmlspecialchars($_POST["email"]);
    }

    // URL: valid format
    if (empty($_POST["url"])) {
        $errors[] = "URL is required.";
    } elseif (!filter_var($_POST["url"], FILTER_VALIDATE_URL)) {
        $errors[] = "Invalid URL format.";
    } else {
        $url = htmlspecialchars($_POST["url"]);
    }

    // Comments: max 250 characters
    if (strlen($_POST["comments"]) > 250) {
        $errors[] = "Comments must not exceed 250 characters.";
    } else {
        $comments = htmlspecialchars($_POST["comments"]);
    }

    // Display results
    if (empty($errors)) {
        echo "<h3>Form Submitted Successfully!</h3>";
        echo "Username: $username<br>";
        echo "Age: $age<br>";
        echo "Email: $email<br>";
        echo "URL: $url<br>";
        echo "Comments: $comments<br>";
    } else {
        echo "<h3>Validation Errors:</h3><ul>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
    }
}
?>

<h2>User Input Form</h2>
<form method="post" action="">
    Username: <input type="text" name="username"><br><br>
    Age: <input type="number" name="age"><br><br>
    Password: <input type="password" name="password"><br><br>
    Email: <input type="text" name="email"><br><br>
    URL: <input type="text" name="url"><br><br>
    Comments:<br>
    <textarea name="comments" rows="5" cols="40"></textarea><br><br>
    <input type="submit" value="Submit">
</form>

</body>
</html>
