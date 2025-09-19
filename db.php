<?php
$host = "localhost"; // Change to your actual DB host if not local (e.g., for cloud DB)
$dbname = "dbh0ccyruzaggz";
$username = "uxp2tzs9hrqjd";
$password = "ddmb1bzrxjkd";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>