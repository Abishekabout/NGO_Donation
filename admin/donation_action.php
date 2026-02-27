<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
}

$id = $_GET['id'];
$status = $_GET['status'];

$conn->query("UPDATE donations SET status='$status' WHERE id='$id'");
header("Location: donations.php");
