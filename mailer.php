<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Replace this with your email address
    $to = "sanjunathan.ts@gmail.com";

    // Sanitize user input to prevent injection
    $name     = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email    = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone    = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $service  = isset($_POST['service']) ? trim($_POST['service']) : '';
    $message  = isset($_POST['message']) ? trim($_POST['message']) : '';

    $subject = "New Message from All City Services Website";

    // ✅ Use \r\n for all line breaks
    $body  = "You have received a new message from the website contact form:\r\n\r\n";
    $body .= "Name: $name\r\n";
    $body .= "Email: $email\r\n";
    $body .= "Phone: $phone\r\n";
    $body .= "Service: $service\r\n\r\n";
    $body .= "Message:\r\n$message\r\n";

    // ✅ Safe and complete headers
    $headers  = "From: All City Services <no-reply@allcityservices.us>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

    // Send Email
    if (mail($to, $subject, $body, $headers)) {
        //echo "✅ Thank you! Your message has been sent.";
		header("Location: index.html?msg=1");
		exit;
		
    } else {
        //echo "❌ Sorry, email could not be sent. Please contact support.";
		header("Location: index.html?msg=2");
		exit;
    }
}
?>
