<?php
include("../config/db.php");

if(isset($_POST['send'])){

    $user_id = $_POST['user_id'];
    $title = $_POST['title'];
    $date = $_POST['date'];
    $message = $_POST['message'];

    // Image upload
    $image_name = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    $path = "event_images/" . $image_name;

    move_uploaded_file($tmp, $path);

    $stmt = $conn->prepare("INSERT INTO notifications 
    (user_id, message, event_title, event_date, event_image) 
    VALUES (?, ?, ?, ?, ?)");

    $stmt->bind_param("issss", $user_id, $message, $title, $date, $path);
    $stmt->execute();

    echo "<script>alert('Event Invite Sent ✅');</script>";
}
?>

<form method="POST" enctype="multipart/form-data">
    <h3>Send Event Invite</h3>

    User ID:
    <input type="number" name="user_id" required><br><br>

    Event Title:
    <input type="text" name="title" required><br><br>

    Event Date:
    <input type="date" name="date" required><br><br>

    Message:
    <textarea name="message" required></textarea><br><br>

    Event Image:
    <input type="file" name="image" required><br><br>

    <button name="send">Send Invite</button>
</form>