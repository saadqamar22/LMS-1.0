<?php
// Example passwords
$passwords = ['123', '456', '789', 'abc123', 'password1', 'welcome123', 'test123', 'qwerty', 'letmein', 'iloveyou', '123', '123', '123'];

// Hash each password and print the result
foreach ($passwords as $password) {
    echo password_hash($password, PASSWORD_DEFAULT) . "\n";
}
?>
