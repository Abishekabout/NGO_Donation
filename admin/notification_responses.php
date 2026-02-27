<?php
include("../config/db.php");

$res = $conn->query(
"SELECT n.*, u.name 
 FROM notifications n
 JOIN users u ON n.user_id = u.id
 WHERE n.response IS NOT NULL
 ORDER BY n.id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Notification Responses</title>
<style>
body{font-family:Arial;background:#f4f6f9;}
table{
    width:90%;
    margin:40px auto;
    border-collapse:collapse;
    background:#fff;
}
th,td{
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
}
th{background:#000;color:#fff;}
.yes{color:#28a745;font-weight:bold;}
.no{color:#dc3545;font-weight:bold;}
</style>
</head>
<body>

<table>
<tr>
    <th>User</th>
    <th>Message</th>
    <th>Response</th>
</tr>

<?php while($row = $res->fetch_assoc()){ ?>
<tr>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['message']) ?></td>
    <td class="<?= $row['response'] ?>">
        <?= strtoupper($row['response']) ?>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
