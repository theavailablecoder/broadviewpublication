<?php
header('Content-Type: application/json');

$response = array('type' => '', 'text' => '');

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Collect and sanitize form data
  $name = isset($_POST['user_name']) ? htmlspecialchars($_POST['user_name']) : '';
  $email = isset($_POST['user_email']) ? filter_var($_POST['user_email'], FILTER_SANITIZE_EMAIL) : '';
  $subject = isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : '';
  $message = isset($_POST['msg']) ? htmlspecialchars($_POST['msg']) : '';

  // Validate required fields
  if (empty($name) || empty($email) || empty($message)) {
    $response['type'] = 'error';
    $response['text'] = 'Please fill out all required fields.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response['type'] = 'error';
    $response['text'] = 'Please enter a valid email address.';
  } else {
    // Email recipient
    $to = "broadviewpublications.com"; // Replace with your email address
    $headers = "From: " . $email . "\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "Content-Type: text/plain; charset=utf-8\r\n";

    $email_body = "Name: $name\n";
    $email_body .= "Email: $email\n";
    $email_body .= "Subject: $subject\n";
    $email_body .= "Message: $message\n";

    // Set MailHog SMTP details
    // ini_set('SMTP', '127.0.0.1');
    // ini_set('smtp_port', '1025');

    // Send email
    if (mail($to, $subject, $email_body, $headers)) {
      $response['type'] = 'success';
      $response['text'] = 'Thank you! Your message has been sent.';
    } else {
      $response['type'] = 'error';
      $response['text'] = 'Sorry, there was an error sending your message. Please try again later.';
    }
  }
} else {
  $response['type'] = 'error';
  $response['text'] = 'Invalid request.';
}

echo json_encode($response);
