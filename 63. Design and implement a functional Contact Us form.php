
//contact.php 

<?php
$success = "";
$error = "";

if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    // Server-side validation
    if (empty($name) || empty($email) || empty($phone) ||
        empty($subject) || empty($message)) {

        $error = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Invalid email address.";

    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {

        $error = "Phone number must contain 10 digits.";

    } else {

        // Email details
        $to = "yourname@example.com";

        $email_message = "Name: $name\n";
        $email_message .= "Email: $email\n";
        $email_message .= "Phone: $phone\n";
        $email_message .= "Subject: $subject\n";
        $email_message .= "Message: $message\n";

        $headers = "From: webmaster@example.com\r\n";
        $headers .= "Reply-To: $email\r\n";

        if (mail($to, $subject, $email_message, $headers)) {
            $success = "Your message has been sent successfully.";
        } else {
            $error = "Sorry, message could not be sent.";
        }
    }
}
?>

<h2>Contact Us</h2>

<form method="post">
    Name:
    <input type="text" name="name" required><br><br>

    Email:
    <input type="email" name="email" required><br><br>

    Phone:
    <input type="text" name="phone" required><br><br>

    Subject:
    <input type="text" name="subject" required><br><br>

    Message:
    <textarea name="message" required></textarea><br><br>

    <input type="submit" name="submit" value="Send Message">
</form>

<?php
echo $success;
echo $error;
?>
