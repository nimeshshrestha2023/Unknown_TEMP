<!-- 62. Write a server-side PHP script to send an email notification to a specified email address.
Accept the recipient email address, subject, and message through an HTML form and
send the email after validating the submitted information. -->

<?php
if (isset($_POST['send'])) {
    $to = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (!$to || empty($subject) || empty($message)) {
        $result = "Please enter valid information!";
    } else {
        $headers = "From: nimesh123shrestha@gmail.com";

        if (mail($to, $subject, $message, $headers)) {
            $result = "Email sent successfully!";
        } else {
            $result = "Email sending failed!";
        }
    }
}
?>

<h2>Send Email Notification</h2>

<form method="POST">
    Recipient Email:
    <input type="email" name="email" required><br><br>

    Subject:
    <input type="text" name="subject" required><br><br>

    Message:
    <textarea name="message" required></textarea><br><br>

    <button type="submit" name="send">Send Email</button>
</form>

<?php
if (isset($result)) {
    echo htmlspecialchars($result);
}
?>
