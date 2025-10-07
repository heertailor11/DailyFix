<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars(trim($_POST["username"]));
    $gender   = isset($_POST["gender"]) ? htmlspecialchars($_POST["gender"]) : "";
    $address  = htmlspecialchars(trim($_POST["address"]));
    $phone    = htmlspecialchars(trim($_POST["phone"]));
    $password = htmlspecialchars(trim($_POST["password"]));

    if (empty($username) || empty($gender) || empty($phone) || empty($password)) {
        echo "<h2>❌ Error: Missing required fields</h2>";
        echo "<p>Please go back and fill all fields.</p>";
        exit();
    }

    $file = fopen("registrations.txt", "a");
    fwrite($file, "$username, $gender, $address, $phone\n");
    fclose($file);

    echo "<h2>✅ Registration Successful</h2>";
    echo "<p>Welcome to DailyFix, <b>$username</b>!</p>";
    echo "<p>Your account details have been saved.</p>";
    echo "<a href='homepage.html'>Go to Homepage</a>";
} 
else
{
    echo "<h2>Invalid Request</h2>";
}
?>
