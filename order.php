<?php
header('Content-Type: application/json');

$response = array('type' => '', 'text' => '');

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = isset($_POST['user_name']) ? htmlspecialchars($_POST['user_name'], ENT_QUOTES, 'UTF-8') : '';
  $email = isset($_POST['user_email']) ? htmlspecialchars($_POST['user_email'], ENT_QUOTES, 'UTF-8') : '';
  $age = isset($_POST['age']) ? filter_var($_POST['age'], FILTER_SANITIZE_NUMBER_INT) : '';
  $phone_number = isset($_POST['phone_number']) ? htmlspecialchars($_POST['phone_number'], ENT_QUOTES, 'UTF-8') : '';
  $school = isset($_POST['school']) ? htmlspecialchars($_POST['school'], ENT_QUOTES, 'UTF-8') : '';
  $city_state = isset($_POST['city_state']) ? htmlspecialchars($_POST['city_state'], ENT_QUOTES, 'UTF-8') : '';
  $address = isset($_POST['address']) ? htmlspecialchars($_POST['address'], ENT_QUOTES, 'UTF-8') : '';
  $requirements = isset($_POST['requirements']) ? htmlspecialchars($_POST['requirements'], ENT_QUOTES, 'UTF-8') : '';

  // Validate required fields
  if (empty($name) || empty($email) || empty($age) || empty($phone_number) || empty($school) || empty($city_state) || empty($address) || empty($requirements)) {
    $response['type'] = 'error';
    $response['text'] = 'Please fill out all required fields.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response['type'] = 'error';
    $response['text'] = 'Please enter a valid email address.';
  } else {
    $to = "your-email@example.com"; // Replace with your email address
    $subject = "New Book Order";
    $headers = "From: " . $email . "\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "Content-Type: text/plain; charset=utf-8\r\n";

    $email_body = "Name: $name\n";
    $email_body .= "Email: $email\n";
    $email_body .= "Age: $age\n";
    $email_body .= "Phone Number: $phone_number\n";
    $email_body .= "School: $school\n";
    $email_body .= "City, State: $city_state\n";
    $email_body .= "Address for Delivery: $address\n";
    $email_body .= "Requirements: $requirements\n";

    // Set PHP mailer configuration
    // ini_set('SMTP', '127.0.0.1');
    // ini_set('smtp_port', '1025');

    if (mail($to, $subject, $email_body, $headers)) {
      $response['type'] = 'success';
      $response['text'] = 'Thank you! Your order has been submitted.';
    } else {
      $response['type'] = 'error';
      $response['text'] = 'Sorry, there was an error submitting your order. Please try again later.';
    }
  }
} else {
  $response['type'] = 'error';
  $response['text'] = 'Invalid request.';
}

echo json_encode($response);
