<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "canteen_db";

$conn = new mysqli($host, $user, $pass, $dbname);
$errorMessage = "";
$orderMessage = "";

if ($conn->connect_error) {
    $errorMessage = "Database connection failed: " . htmlspecialchars($conn->connect_error);
}

// 1. Delete / Cancel an Order
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_order"]) && $errorMessage === "") {
    $deleteId = (int)($_POST["order_id"] ?? 0);
    if ($deleteId > 0) {
        $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $deleteId);
            if ($stmt->execute()) {
                $orderMessage = "Order #" . $deleteId . " deleted.";
            } else {
                $errorMessage = "Failed to delete order.";
            }
            $stmt->close();
        }
    }
}

// 2. Update Order Status
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_status"]) && $errorMessage === "") {
    $orderId = (int)($_POST["order_id"] ?? 0);
    $newStatus = $_POST["new_status"] ?? "Pending";
    $allowedStatuses = ["Pending", "Preparing", "Ready", "Completed"];

    if ($orderId > 0 && in_array($newStatus, $allowedStatuses, true)) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("si", $newStatus, $orderId);
            if ($stmt->execute()) {
                $orderMessage = "Order #" . $orderId . " updated to <strong>" . htmlspecialchars($newStatus) . "</strong>.";
            } else {
                $errorMessage = "Failed to update order status.";
            }
            $stmt->close();
        }
    }
}

// 3. Submit a New Pre-Order
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit_order"]) && $errorMessage === "") {
    $studentName = trim($_POST["student_name"] ?? "");
    $meal = trim($_POST["meal"] ?? "");
    $pickupTime = trim($_POST["pickup_time"] ?? "");

    if ($studentName !== "" && $meal !== "" && $pickupTime !== "") {
        $stmt = $conn->prepare("INSERT INTO orders (student_name, meal, pickup_time, status) VALUES (?, ?, ?, 'Pending')");
        if ($stmt) {
            $stmt->bind_param("sss", $studentName, $meal, $pickupTime);
            if ($stmt->execute()) {
                $orderMessage = "Pre-order submitted for <strong>" . htmlspecialchars($studentName) . "</strong>.";
            } else {
                $errorMessage = "Failed to submit order.";
            }
            $stmt->close();
        }
    } else {
        $errorMessage = "Please fill in student name, meal, and pickup time.";
    }
}

// 4. Filter Orders by Status
$allowedFilters = ["All", "Pending", "Preparing", "Ready", "Completed"];
$selectedFilter = $_GET["status_filter"] ?? "All";
if (!in_array($selectedFilter, $allowedFilters, true)) {
    $selectedFilter = "All";
}

// 5. Fetch Orders for Display
$ordersResult = null;
if ($errorMessage === "") {
    if ($selectedFilter === "All") {
        $ordersResult = $conn->query("SELECT id, student_name, meal, pickup_time, status FROM orders ORDER BY id DESC");
    } else {
        $stmt = $conn->prepare("SELECT id, student_name, meal, pickup_time, status FROM orders WHERE status = ? ORDER BY id DESC");
        if ($stmt) {
            $stmt->bind_param("s", $selectedFilter);
            $stmt->execute();
            $ordersResult = $stmt->get_result();
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Campus Canteen Pre-Order</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 820px;
            margin: 24px auto;
            padding: 0 16px;
            background: #f5f5f5;
            color: #222;
        }
        .item {
            background: #fff;
            padding: 16px;
            margin-bottom: 16px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }
        .msg {
            padding: 10px 14px;
            background: #e6f4ea;
            color: #137333;
            margin-bottom: 12px;
            border-radius: 6px;
        }
        .err {
            padding: 10px 14px;
            background: #fce8e6;
            color: #a50e0e;
            margin-bottom: 12px;
            border-radius: 6px;
        }
        ul {
            padding-left: 18px;
        }
        li {
            margin-bottom: 10px;
            line-height: 1.5;
        }
        button {
            cursor: pointer;
            padding: 4px 10px;
        }
    </style>
</head>
<body>
    <h2>Campus Canteen Pre-Order</h2>

    <?php if ($orderMessage !== ""): ?>
        <div class="msg"><?php echo $orderMessage; ?></div>
    <?php endif; ?>

    <?php if ($errorMessage !== ""): ?>
        <div class="err"><?php echo $errorMessage; ?></div>
    <?php endif; ?>

    <div class="item">
        <h3>Place a Pre-Order</h3>
        <form method="POST" action="">
            <p>
                <label>Your Name:</label><br>
                <input type="text" name="student_name" required>
            </p>
            <p>
                <label>Choose Meal:</label><br>
                <select name="meal">
                    <option value="Jollof Rice with Grilled Chicken (GHS 35)">Jollof Rice with Grilled Chicken (GHS 35)</option>
                    <option value="Waakye Special (GHS 30)">Waakye Special (GHS 30)</option>
                    <option value="Fried Rice & Fish (GHS 32)">Fried Rice & Fish (GHS 32)</option>
                </select>
            </p>
            <p>
                <label>Pickup Time:</label><br>
                <input type="time" name="pickup_time" required>
            </p>
            <button type="submit" name="submit_order" value="1">Submit Pre-Order</button>
        </form>
    </div>

    <div class="item">
        <h3>Recent Pre-Orders</h3>
        <form method="GET" action="" style="margin-bottom: 12px;">
            <label>Filter by Status:</label>
            <select name="status_filter">
                <?php foreach ($allowedFilters as $filterOption): ?>
                    <option value="<?php echo $filterOption; ?>" <?php echo ($selectedFilter === $filterOption) ? "selected" : ""; ?>>
                        <?php echo $filterOption; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Filter</button>
        </form>

        <?php if ($ordersResult && $ordersResult->num_rows > 0): ?>
            <ul>
                <?php while ($row = $ordersResult->fetch_assoc()): ?>
                    <li>
                        <strong>#<?php echo (int)$row["id"]; ?></strong> —
                        <?php echo htmlspecialchars($row["student_name"]); ?>:
                        <?php echo htmlspecialchars($row["meal"]); ?>
                        (Pickup: <?php echo htmlspecialchars($row["pickup_time"]); ?>) —
                        <em><?php echo htmlspecialchars($row["status"]); ?></em>
                        <form method="POST" action="" style="display:inline;">
                            <input type="hidden" name="order_id" value="<?php echo (int)$row["id"]; ?>">
                            <select name="new_status">
                                <?php foreach (["Pending", "Preparing", "Ready", "Completed"] as $st): ?>
                                    <option value="<?php echo $st; ?>" <?php echo ($row["status"] === $st) ? "selected" : ""; ?>>
                                        <?php echo $st; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" name="update_status" value="1">Update</button>
                        </form>
                        <form method="POST" action="" style="display:inline;">
                            <input type="hidden" name="order_id" value="<?php echo (int)$row["id"]; ?>">
                            <button type="submit" name="delete_order" value="1">Delete</button>
                        </form>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p>No pre-orders yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>