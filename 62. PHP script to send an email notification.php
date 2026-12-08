//send_email.php
<?php
$success = "";
$error = "";

if (isset($_POST['send'])) {
    $to = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";
    } elseif (empty($subject) || empty($message)) {
        $error = "All fields are required.";
    } else {
        $headers = "From: webmaster@example.com";

        if (mail($to, $subject, $message, $headers)) {
            $success = "Email sent successfully.";
        } else {
            $error = "Unable to send email.";
        }
    }
}
?>

<form method="post">
    Recipient Email:
    <input type="email" name="email" required><br><br>

    Subject:
    <input type="text" name="subject" required><br><br>

    Message:
    <textarea name="message" required></textarea><br><br>

    <input type="submit" name="send" value="Send Email">
</form>

<?php
echo $success;
echo $error;
?>
