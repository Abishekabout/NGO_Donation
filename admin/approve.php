<?php
include("../config/db.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $conn->query(
        "UPDATE donations SET status='approved' WHERE id='$id'"
    );
}

header("Location: admin_donations.php");
exit();
