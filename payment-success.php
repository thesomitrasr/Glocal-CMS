<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
$data = json_decode(file_get_contents("php://input"), true);
#print_r($data); die;
$payment_id = $data['razorpay_payment_id'];
$name = $data['name'];
$email = $data['email'];
$phone = $data['phone'];
$amount = $data['amount'];

// Save to database (example only)
$conn = new mysqli('localhost', 'go_CRM', '%*MGf~@Bo&Xh', 'go_CRM');
$stmt = $conn->prepare("INSERT INTO payments (payment_id, name, email, phone, amount) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("ssssd", $payment_id, $name, $email, $phone, $amount);
$stmt->execute();

echo json_encode(['status' => 'success']);
?>