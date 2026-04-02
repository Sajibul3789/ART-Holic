<?php
session_start();
include 'config.php';
include 'navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_form.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($order_id <= 0) {
    header("Location: orders.php");
    exit();
}

$query = "
    SELECT 
        u.id AS user_id, u.username, u.email, u.address,
        o.id AS order_id, o.total, o.status, o.date, o.payment_method, o.payment_details,
        oi.id AS order_item_id, oi.quantity, oi.subtotal, oi.price, oi.order_date,
        i.name AS image_name
    FROM users u
    JOIN orders o ON u.id = o.user_id
    JOIN order_items oi ON o.id = oi.order_id
    JOIN images i ON oi.image_id = i.id
    WHERE o.id = ? AND o.user_id = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

$user_data = null;
$order_data = null;
$items = [];
$subtotal = 0;

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if (!$user_data) {
            $user_data = [
                'user_id' => $row['user_id'],
                'username' => $row['username'],
                'email' => $row['email'],
                'address' => $row['address']
            ];
            $order_data = [
                'order_id' => $row['order_id'],
                'total' => $row['total'],
                'status' => $row['status'],
                'date' => $row['date'],
                'payment_method' => $row['payment_method'],
                'payment_details' => $row['payment_details']
            ];
        }
        $items[] = $row;
        $subtotal += $row['subtotal'];
    }
} else {
    header("Location: orders.php");
    exit();
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Receipt</title>
    <link rel="stylesheet" href="assets/css/receipt.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <div class="container" id="receipt">

        <div class="site-header">
            <h1>ART Holic</h1>
            <a href="https://www.artholic.com" target="_blank">www.artholic.com</a>
        </div>

        <h2>RECEIPT</h2>

        <div class="invoice-date">
            <p><strong>Date:</strong> <?php echo date('F j, Y', strtotime($order_data['date'])); ?></p>
        </div>

        <div class="order-details">
            <p><strong>Order ID:</strong> <?php echo htmlspecialchars($order_data['order_id']); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($order_data['status']); ?></p>
            <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($order_data['payment_method']); ?></p>
            <p><strong>Payment Details:</strong> <?php echo htmlspecialchars(!empty($order_data['payment_details']) ? $order_data['payment_details'] : 'Not Available'); ?></p>
        </div>

        <div class="billed-to">
            <p><strong>Billed To</strong></p>
            <p><strong>User ID:</strong> <?php echo htmlspecialchars($user_data['user_id']); ?></p>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($user_data['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user_data['email']); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($user_data['address']); ?></p>
        </div>

        <div class="table-wrapper">
            <table>
                <tr>
                    <th>SL</th>
                    <th>Title</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Order Date</th>
                    <th>Subtotal</th>
                </tr>
                <?php foreach ($items as $index => $item) { ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo htmlspecialchars($item['image_name']); ?></td>
                        <td class="quantity"><?php echo htmlspecialchars($item['quantity']); ?></td>
                        <td class="price"><?php echo number_format($item['price'], 2); ?></td>
                        <td><?php echo date('F j, Y', strtotime($item['order_date'])); ?></td>
                        <td class="subtotal"><?php echo number_format($item['subtotal'], 2); ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>

        <div class="total-section">
            <p><strong>Subtotal:</strong> <?php echo number_format($subtotal, 2); ?></p>
            <p><strong>Tax (5%):</strong> <?php echo number_format($subtotal * 0.05, 2); ?></p>
            <p class="highlight-total"><strong>Total:</strong> <?php echo number_format($subtotal * 1.05, 2); ?></p>
        </div>

    </div>

    <div class="btn-group">
        <button class="btn" onclick="window.print()"><i class="fas fa-print"></i> Print Receipt</button>
        <button class="btn" id="downloadPDF"><i class="fas fa-download"></i> Download PDF</button>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
    <script>
        document.getElementById("downloadPDF").addEventListener("click", function() {
            const element = document.getElementById("receipt");
            html2pdf()
                .from(element)
                .set({
                    margin: [2, 2, 2, 2], // Further reduced margins
                    filename: 'Order_Receipt_<?php echo $order_data['order_id']; ?>.pdf',
                    html2canvas: {
                        scale: 1.5,
                        useCORS: true
                    },
                    jsPDF: {
                        unit: 'mm',
                        format: 'a4',
                        orientation: 'portrait',
                        compress: true
                    }
                })
                .save();
        });
    </script>

</body>

</html>

<?php include 'footer.php'; ?>