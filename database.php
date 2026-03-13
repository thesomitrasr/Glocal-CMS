<?php

// $mysqli = new mysqli('localhost', 'username', 'password', 'database');
// $conn = new mysqli('localhost', 'go_CRM', '%*MGf~@Bo&Xh', 'go_CRM');
$conn = new mysqli('127.0.0.1', 'headfuig_CRM', 'XttWyw[_I2u[', 'headfuig_CRM');

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}