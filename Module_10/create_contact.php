<?php
require_once './Module_9/config.php';
require_once './Module_9/DatabaseMySQLi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Contact</title>
</head>
<body>

<h2>Contact Us</h2>

<form method="post" action="">
    <label>Name:</label>
    <input type="text" name="name" required minlength="2">

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Message:</label>
    <textarea name="message" required minlength="5"></textarea>

    <button type="submit" name="submit">Send</button>
</form>

<?php
if (isset($_POST['submit'])) {

    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars(trim($_POST['message']));

    if (
        !empty($name) &&
        filter_var($email, FILTER_VALIDATE_EMAIL) &&
        !empty($message)
    ) {

        $db = DatabaseMySQLi::getInstance();
        $sql = "INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)";
        $db->query($sql, [$name, $email, $message]);

        echo "<p style='color:green;'>Message sent successfully!</p>";

    } else {
        echo "<p style='color:red;'>Please fill all fields correctly.</p>";
    }
}
?>

</body>
</html>
