<?php

$conn = new mysqli("127.0.0.1", "root", "", "kasiconnect_db", 3307);

if ($conn->connect_error) {
    die(" Database Connection FAILED: " . $conn->connect_error);
}


?>