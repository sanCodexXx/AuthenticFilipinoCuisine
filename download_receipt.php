<?php
session_start();
require 'includes/auth.php';

if (!isset($_GET['order_id'])) {
    header("Location: home.php");
    exit();
}

$order_id = intval($_GET['order_id']);

$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    header("Location: home.php");
    exit();
}

$items_stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items = $items_stmt->get_result();

header('Content-Type: text/html');
header('Content-Disposition: attachment; filename="receipt_' . $order['order_number'] . '.html"');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt - <?php echo $order['order_number']; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 2rem;
            background: #f5f5f5;
        }
        
        .receipt {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid #e0e0e0;
            margin-bottom: 1.5rem;
        }
        
        .header img {
            height: 60px;
            margin-bottom: 0.5rem;
        }
        
        .header h2 {
            color: #B8860B;
            margin-bottom: 0.25rem;
        }
        
        .info-section {
            background: #f8f8f8;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #e0e0e0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.5rem;
        }
        
        th, td {
            padding: 0.8rem;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        
        th {
            background: #f8f8f8;
        }
        
        .total-row {
            font-weight: bold;
            font-size: 1.1rem;
        }
        
        .total-row td {
            border-top: 2px solid #e0e0e0;
        }
        
        .text-right {
            text-align: right;
        }
        
        .footer {
            text-align: center;
            padding-top: 1rem;
            border-top: 1px solid #e0e0e0;
            color: #666;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <img src="assets/logo.png" alt="Logo">
            <h2>Authentic Filipino Cuisine</h2>
            <p>Order Receipt</p>
        </div>
        
        <div class="info-section">
            <div class="info-row">
                <strong>Order Number:</strong>
                <span><?php echo $order['order_number']; ?></span>
            </div>
            <div class="info-row">
                <strong>Date:</strong>
                <span><?php echo date('F d, Y h:i A', strtotime($order['created_at'])); ?></span>
            </div>
            <div class="info-row">
                <strong>Order Type:</strong>
                <span><?php echo ucfirst($order['order_type']); ?></span>
            </div>
            <div class="info-row">
                <strong>Payment Method:</strong>
                <span><?php echo ucfirst($order['payment_method']); ?></span>
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while($item = $items->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td>₱<?php echo number_format($item['price'], 2); ?></td>
                    <td>₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right"><strong>Subtotal:</strong></td>
                    <td>₱<?php echo number_format($order['subtotal'], 2); ?></td>
                </tr>
              
                <tr class="total-row">
                    <td colspan="3" class="text-right"><strong>Total:</strong></td>
                    <td>₱<?php echo number_format($order['total_amount'], 2); ?></td>
                </tr>
            </tfoot>
        </table>
        
        <div class="footer">
            <p>Thank you for ordering with us!</p>
            <p>AFC@gmail.com | +63 XXX XXX XXXX</p>
        </div>
    </div>
</body>
</html>