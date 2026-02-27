<?php
session_start();
include("./config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all donations for this user, including pending and rejected
$sql = "SELECT * FROM donations WHERE user_id='$user_id' ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Donation History</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: 'Poppins', sans-serif;
        }

        body{
            background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
            min-height:100vh;
            padding:40px 20px;
            color:#fff;
        }

        h2{
            text-align:center;
            font-weight:600;
            margin-bottom:30px;
            letter-spacing:1px;
        }

        .table-container{
            max-width:1100px;
            margin:0 auto;
            background:rgba(255,255,255,0.08);
            backdrop-filter:blur(12px);
            border-radius:15px;
            padding:25px;
            box-shadow:0 8px 25px rgba(0,0,0,0.4);
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:linear-gradient(45deg,#ff416c,#ff4b2b);
            padding:14px;
            font-weight:600;
            border:none;
        }

        td{
            padding:15px;
            text-align:center;
            border-bottom:1px solid rgba(255,255,255,0.1);
        }

        tr:hover{
            background:rgba(255,255,255,0.05);
            transition:0.3s;
        }

        td img{
            width:80px;
            height:80px;
            object-fit:cover;
            border-radius:10px;
            box-shadow:0 4px 10px rgba(0,0,0,0.4);
        }

        .status-approved{
            color:#00ff88;
            font-weight:600;
        }

        .status-pending{
            color:#ffcc00;
            font-weight:600;
        }

        .status-rejected{
            color:#ff4d4d;
            font-weight:600;
        }

        .no-data{
            text-align:center;
            margin-top:20px;
            font-size:18px;
            opacity:0.8;
        }

        .back{
            display:inline-block;
            margin-top:30px;
            padding:10px 25px;
            border-radius:30px;
            background:linear-gradient(45deg,#36d1dc,#5b86e5);
            color:#fff;
            text-decoration:none;
            font-weight:500;
            transition:0.3s;
        }

        .back:hover{
            transform:scale(1.05);
            box-shadow:0 5px 15px rgba(0,0,0,0.4);
        }

        @media(max-width:768px){
            table, thead, tbody, th, td, tr{
                display:block;
            }

            th{
                display:none;
            }

            tr{
                margin-bottom:15px;
                background:rgba(255,255,255,0.08);
                padding:15px;
                border-radius:10px;
            }

            td{
                border:none;
                text-align:left;
                padding:8px 0;
            }
        }
    </style>
</head>
<body>

<h2>My Donation History</h2>

<div class="table-container">

<?php if($result->num_rows > 0){ ?>
<table>
    <tr>
        <th>Amount / Item</th>
        <th>Item Image</th>
        <th>Status</th>
    </tr>

    <?php $i=1; while($row = $result->fetch_assoc()){ ?>
    <tr>
        
        <td>
            <?php
            if($row['donation_type']=='money') {
                echo !empty($row['amount']) ? '₹'.$row['amount'] : '0';
            } else {
                echo !empty($row['item_details']) ? htmlspecialchars($row['item_details']) : '-';
            }
            ?>
        </td>
        <td>
            <?php
            if($row['donation_type']=='item' && !empty($row['item_image'])) {
                echo '<img src="../uploads/items/'.htmlspecialchars($row['item_image']).'" alt="Item">';
            } else {
                echo "-";
            }
            ?>
        </td>
        <td>
            <?php
            $status = strtolower($row['status']);
            if($status == 'approved') echo '<span class="status-approved">Approved</span>';
            elseif($status == 'pending') echo '<span class="status-pending">Pending</span>';
            elseif($status == 'rejected') echo '<span class="status-rejected">Rejected</span>';
            else echo htmlspecialchars($row['status']);
            ?>
        </td>
    </tr>
    <?php } ?>
</table>
<?php } else { ?>
<p class="no-data">No donations yet.</p>
<?php } ?>

</div>

<div style="text-align:center;">
    <a class="back" href="index.php">Back to Dashboard</a>
</div>

</body>
</html>