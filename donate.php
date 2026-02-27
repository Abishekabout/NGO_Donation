<?php
session_start();
include("./config/db.php");

// Check if user logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['donate'])) {

    $user_id = $_SESSION['user_id'];
    $type = $_POST['donation_type'];

    $amount = NULL;
    $item_details = NULL;
    $item_image = NULL;

    // MONEY DONATION
    if ($type == "money") {
        if (empty($_POST['amount'])) {
            $message = "<p class='error'>Please enter amount</p>";
        } else {
            $amount = $_POST['amount'];
        }
    }

    // ITEM DONATION
    if ($type == "item") {

        if (empty($_POST['item_type'])) {
            $message = "<p class='error'>Please select item type</p>";
        } else {
            $item_details = $_POST['item_type'];

            if ($item_details == "Other") {
                $item_details = $_POST['other_item'];
            }

            // IMAGE UPLOAD
            if (!empty($_FILES['item_image']['name'])) {

                $folder = "../uploads/items/";
                if (!is_dir($folder)) {
                    mkdir($folder, 0777, true);
                }

                $fileName = time() . "_" . basename($_FILES['item_image']['name']);
                $target = $folder . $fileName;

                if (move_uploaded_file($_FILES['item_image']['tmp_name'], $target)) {
                    $item_image = $fileName;
                }
            }
        }
    }

    // INSERT INTO DB
    if ($message == "") {
        $sql = "INSERT INTO donations 
                (user_id, donation_type, amount, item_details, item_image, status)
                VALUES 
                ('$user_id', '$type', '$amount', '$item_details', '$item_image', 'pending')";

        if ($conn->query($sql)) {
            $message = "<p class='success'>Donation submitted ✔ Waiting for admin approval</p>";
        } else {
            $message = "<p class='error'>DB Error: ".$conn->error."</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donate</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }

        .card {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(15px);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.4);
            color: #fff;
            animation: fadeIn 0.8s ease-in-out;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: none;
            outline: none;
            background: rgba(255,255,255,0.15);
            color: #000000;
        }

        input::placeholder, textarea::placeholder {
            color: #ddd;
        }

        label {
            font-size: 14px;
            color: #ccc;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(45deg, #ff512f, #dd2476);
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(255,81,47,0.4);
        }

        .success {
            background: rgba(0,255,0,0.15);
            padding: 10px;
            border-radius: 6px;
            text-align: center;
            margin-bottom: 10px;
        }

        .error {
            background: rgba(255,0,0,0.15);
            padding: 10px;
            border-radius: 6px;
            text-align: center;
            margin-bottom: 10px;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            opacity: 0.8;
        }

        a:hover {
            opacity: 1;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        @media(max-width: 600px){
            .card {
                padding: 20px;
            }
        }
    </style>

    <script>
        function toggleDonation(){
            var type = document.getElementById("donation_type").value;
            document.getElementById("moneyBox").style.display = (type == "money") ? "block" : "none";
            document.getElementById("itemBox").style.display  = (type == "item")  ? "block" : "none";
        }

        function toggleOther(){
            var type = document.getElementById("item_type").value;
            document.getElementById("otherBox").style.display = (type == "Other") ? "block" : "none";
        }
    </script>
</head>
<body>

<div class="container">
<div class="card">

<h2>Make a Donation 💖</h2>

<?php echo $message; ?>

<form method="post" enctype="multipart/form-data">

    <select name="donation_type" id="donation_type" onchange="toggleDonation()" required>
        <option value="">Select Donation Type</option>
        <option value="money">Money Donation</option>
        <option value="item">Item Donation</option>
    </select>

    <div id="moneyBox" style="display:none;">
        <input type="number" name="amount" placeholder="Enter Amount ₹">
    </div>

    <div id="itemBox" style="display:none;">

        <label>Upload Item Image</label>
        <input type="file" name="item_image" accept="image/*">

        <label>Select Item Type</label>
        <select name="item_type" id="item_type" onchange="toggleOther()">
            <option value="Clothes">Clothes</option>
            <option value="Food">Food</option>
            <option value="Toys">Toys</option>
            <option value="Books">Books</option>
            <option value="Other">Other</option>
        </select>

        <div id="otherBox" style="display:none;">
            <textarea name="other_item" placeholder="Enter item details"></textarea>
        </div>

    </div>

    <button type="submit" name="donate">Donate Now 🚀</button>

</form>

<a href="index.php">← Back to Dashboard</a>

</div>
</div>

</body>
</html>