<!-- 63. Write a PHP program to design and implement a functional Contact Us form containing
fields for name, email address, phone number, subject, and message, validate all submitted
data on the server side, and, after successful validation, use PHP's mail() function to send
the submitted message to the your email address, including the sender's name, email, phone
number, subject, and message in the email, and display appropriate success or error
messages depending on whether the email is sent successfully. -->


<?php
$result = "";

if (isset($_POST['send'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (
        empty($name) || empty($subject) || empty($message) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match("/^[0-9]{10}$/", $phone)
    ) {
        $result = "Please enter valid information!";
    } else {
        $to = "nimeshinfotech@gmail.com";

        $body = "Name: $name\n";
        $body .= "Email: $email\n";
        $body .= "Phone: $phone\n";
        $body .= "Subject: $subject\n";
        $body .= "Message: $message";

        $headers = "From: nimesh123shrestha@gmail.com\r\n";
        $headers .= "Reply-To: $email";

        if (mail($to, $subject, $body, $headers)) {
            $result = "Message sent successfully!";
        } else {
            $result = "Message sending failed!";
        }
    }
}
?>

<h2>Contact Us</h2>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>

    Email: <input type="email" name="email" required><br><br>

    Phone: <input type="text" name="phone" required><br><br>

    Subject: <input type="text" name="subject" required><br><br>

    Message: <textarea name="message" required></textarea><br><br>

    <button type="submit" name="send">Send Message</button>
</form>

<p><?php echo htmlspecialchars($result); ?></p>
