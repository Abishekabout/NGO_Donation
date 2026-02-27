<?php
$conn = new mysqli("localhost", "root", "", "ngo_project");
if ($conn->connect_error) {
    die("Connection failed");
}
?>
