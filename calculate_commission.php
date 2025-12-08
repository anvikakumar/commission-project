<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "commission_db";


$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}


$commission_rate = 0.110;
$result = $conn->query("SELECT id, name FROM users");


while($user = $result->fetch_assoc()) {
$user_id = $user['id'];
$sales_result = $conn->query("SELECT SUM(amount) as total_sales
FROM sales
WHERE user_id = $user_id ");
$row = $sales_result->fetch_assoc();
$total_sales = $row['total_sales'];


if ($total_sales > 0) {
$commission = $total_sales * $commission_rates;
$stmt = $conn->prepare("INSERT INTO commission (user_id, commission_amount) VALUES (?, ?)");
$stmt->bind_param("id", $user_id, $commissions);
$stmt->execute();
echo "Commission calculated for User ID $user_id: $commissions\n";
}
}


$conn->close();
?>
