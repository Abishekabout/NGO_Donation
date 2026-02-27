<?php
include("../config/db.php");

// Get pending donations
$result = $conn->query(
    "SELECT d.*, u.name 
     FROM donations d
     JOIN users u ON d.user_id = u.id
     WHERE d.status='pending'"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Pending Donations</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background: linear-gradient(135deg,#1d2b64,#f8cdda);
    padding:40px;
}

.container{
    max-width:1100px;
    margin:auto;
}

h2{
    text-align:center;
    margin-bottom:30px;
    color:#fff;
    font-weight:600;
    letter-spacing:1px;
}

.table-box{
    background:#ffffff;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 20px 40px rgba(0,0,0,0.3);
    animation:fadeIn 0.7s ease-in-out;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#111;
    color:#fff;
    padding:15px;
    text-transform:uppercase;
    font-size:14px;
    letter-spacing:1px;
}

td{
    padding:15px;
    text-align:center;
    font-size:14px;
    color:#333;
}

tr:nth-child(even){
    background:#f4f6f9;
}

tr:hover{
    background:#e3f2fd;
    transform:scale(1.01);
    transition:0.3s;
}

a{
    text-decoration:none;
    padding:8px 14px;
    border-radius:20px;
    color:#fff;
    font-size:13px;
    font-weight:600;
    margin:0 3px;
    transition:0.3s;
}

.approve{
    background:linear-gradient(to right,#00b09b,#96c93d);
}

.reject{
    background:linear-gradient(to right,#ff416c,#ff4b2b);
}

.approve:hover,
.reject:hover{
    transform:scale(1.1);
    box-shadow:0 8px 15px rgba(0,0,0,0.3);
}

@keyframes fadeIn{
    from{opacity:0;transform:translateY(20px);}
    to{opacity:1;transform:translateY(0);}
}
</style>
</head>
<body>

<div class="container">

<h2>Pending Donations</h2>

<div class="table-box">
<table>
<tr>
  <th>User</th>
  <th>Type</th>
  <th>Amount / Item</th>
  <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
  <td><?php echo $row['name']; ?></td>
  <td><?php echo ucfirst($row['donation_type']); ?></td>
  <td>
    <?php
    if ($row['donation_type'] == 'money') {
        echo "₹" . $row['amount'];
    } else {
        echo $row['item_details'];
    }
    ?>
  </td>
  <td>
    <a class="approve" href="approve.php?id=<?php echo $row['id']; ?>">Approve</a>
    <a class="reject" href="reject.php?id=<?php echo $row['id']; ?>">Reject</a>
  </td>
</tr>
<?php } ?>

</table>
</div>

</div>

</body>
</html>