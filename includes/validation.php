<?php
function validateUsername($username) {
    if (empty($username)) {
        return "Username is required";
    }
    return "";
}

function validateEmail($email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email format";
    }
    return "";
}

function validatePassword($password) {
    if (strlen($password) < 6) {
        return "Password must be at least 6 characters";
    }
    return "";
}
?>