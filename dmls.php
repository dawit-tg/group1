<?php
$name = $email = $password = $Bdate = $country = $gender = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (empty($_POST["fname"])) {
        $errors['name'] = "Name is required.";
    } else {
        $name = group1($_POST["fname"]);
    }
    if (empty($_POST["email"])) {
        $errors['email'] = "Email is required.";
    } else {
        $email = group1($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Invalid email format.";
        }
    }
    if (empty($_POST["gender"])) {
        $errors['gender'] = "Gender is required.";
    } else {
        $gender = group1($_POST["gender"]);
    }
    if (empty($_POST["country"])) {
        $errors['country'] = "Country is required.";
    } else {
        $country = group1($_POST["country"]);
    }

    if (empty($_POST["birthdate"])) {
        $errors['birthdate'] = "Birthdate is required.";
    } else {
        $Bdate = group1($_POST["birthdate"]);
    }
        echo "Name: " . $name . "&nbsp;&nbsp;&nbsp;Email: " . $email . "&nbsp;&nbsp;&nbsp;Gender: " . $gender . "&nbsp;&nbsp;&nbsp;Country: " . $country . "&nbsp;&nbsp;&nbsp;Birthdate: " . $Bdate;
    
}

function group1($data) {
    $data = trim($data); 
    $data = htmlspecialchars($data); 
    return $data; 
}
if (!empty($errors)) {
    foreach ($errors as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
}
?>
