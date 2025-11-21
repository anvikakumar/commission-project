<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Commission Dashboard</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 60%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>
    <h2>Commission Dashboard</h2>
    <table>
        <tr>
            <th>User</th>
            <th>Commission Amount</th>
            <th>Calculated At</th>
        </tr>
        <?php
        // Connect to MySQL
        $conn = new mysqli("localhost", "root", "", "commission_db");
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Fetch commission data
        $result = $conn->query("SELECT u.name, c.commission_amount, c.calculated_at
                                FROM commission c
                                JOIN users u ON c.user_id = u.id
                                ORDER BY c.calculated_at DESC");

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['name']}</td>
                        <td>{$row['commission_amount']}</td>
                        <td>{$row['calculated_at']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No commissions calculated yet.</td></tr>";
        }

        $conn->close();
        ?>
    </table>
</body>
</html>

