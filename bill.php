<!DOCTYPE html>
<html>
<head>
<title>Bill Amount</title>
<style>
body {
    font-family: Arial;
    background-color: #e6f2ff;
}

.box {
    width: 500px;
    margin: auto;
    background: white;
    padding: 20px;
    margin-top: 50px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px gray;
}
</style>
</head>

<body>

<div class="box">
<h2>📖 BILL DETAILS</h2>

<?php

// Get Prices (if empty → 0)
$p1 = $_POST['b1price'] ?: 0;
$p2 = $_POST['b2price'] ?: 0;
$p3 = $_POST['b3price'] ?: 0;
$p4 = $_POST['b4price'] ?: 0;
$p5 = $_POST['b5price'] ?: 0;

// Original Amount
$total = $p1 + $p2 + $p3 + $p4 + $p5;

// Discount Logic
if ($total >= 5000) {
    $discount = $total * 0.25;
    $rate = "25%";
} else {
    $discount = $total * 0.10;
    $rate = "10%";
}

// Final Amount
$final = $total - $discount;

// Output
echo "<p><b>Original Amount:</b> Rs. $total</p>";
echo "<p><b>Discount ($rate):</b> Rs. $discount</p>";
echo "<p><b>Final Bill Amount:</b> Rs. $final</p>";

?>

<br>
<a href="bookstore.html">⬅ Back to Billing</a>

</div>

</body>
</html>
