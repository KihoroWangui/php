
<?php

function validateCustomer($data) {
    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // First name
        if (empty(trim($data["firstname"]))) {
            $errors[] = "First name is required";
        } elseif (!preg_match("/^[a-zA-Z ]*$/", $data["firstname"])) {
            $errors[] = "Only letters and white space allowed in first name";
        }

        // Last name
        if (empty(trim($data["lastname"]))) {
            $errors[] = "Last name is required";
        } elseif (!preg_match("/^[a-zA-Z ]*$/", $data["lastname"])) {
            $errors[] = "Only letters and white space allowed in last name";
        }

        // Email
        if (empty(trim($data["email"]))) {
            $errors[] = "Email is required";
        } elseif (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format";
        }

        // Phone number (Kenyan format: 07XXXXXXXX)
        if (empty(trim($data["phone"]))) {
            $errors[] = "Phone number is required";
        } elseif (!preg_match("/^07[0-9]{8}$/", $data["phone"])) {
            $errors[] = "Invalid phone number";
        }

        // National ID (8 digits)
        if (empty(trim($data["nationalid"]))) {
            $errors[] = "National ID is required";
        } elseif (!preg_match("/^[0-9]{8}$/", $data["nationalid"])) {
            $errors[] = "Invalid national ID";
        }

        // Password (minimum 8 characters)
        if (empty($data["password"])) {
            $errors[] = "Password is required";
        } elseif (strlen($data["password"]) < 8) {
            $errors[] = "Password must be at least 8 characters";
        }
    }

    if (!empty($errors)) {
        return $errors;
    }

    return "success";
}

?>
