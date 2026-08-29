<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $message = $_POST["message"];

    $to = "hasyimalarif14@gmail.com"; // Ganti dengan alamat email penerima
    $subject = "New Contact Form Submission";
    $headers = "From: $email";

    $email_body = "Name: $name\nEmail: $email\n\nMessage:\n$message";

    // Mengirim email
    if (mail($to, $subject, $email_body, $headers)) {
        echo "Email sent successfully.";
    } else {
        echo "Error sending email.";
    }
} else {
    echo "Invalid request.";
}
?>
