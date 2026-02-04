<?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = htmlspecialchars($_POST['name'] ?? '');
        $email = htmlspecialchars($_POST['email'] ?? '');
        $message = htmlspecialchars($_POST['message'] ?? '');
        
        if (!empty($name) && !empty($email) && !empty($message)) {
            echo "Thank you for your submission, " . $name . "!";
        } else {
            echo "Please fill in all fields.";
        }
    } else {
        echo "No form data received.";
    }
?>