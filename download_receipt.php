<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['order_id'])) {
    header("Location: login_form.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['order_id'];

// Fetch order details
$order_sql = "SELECT * FROM orders WHERE id = ? AND user_id = ?";
$order_stmt = $conn->prepare($order_sql);
$order_stmt->bind_param("ii", $order_id, $user_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();
$order = $order_result->fetch_assoc();
$order_stmt->close();

if (!$order) {
    header("Location: profile.php?error=Invalid order.");
    exit();
}

// Fetch user details
$user_sql = "SELECT username, email, address FROM users WHERE id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();
$user_stmt->close();

// Fetch order items and store for reuse
$items_sql = "SELECT i.name, oi.quantity, oi.price FROM order_items oi JOIN images i ON oi.image_id = i.id WHERE oi.order_id = ?";
$items_stmt = $conn->prepare($items_sql);
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items_result = $items_stmt->get_result();
$items = $items_result->fetch_all(MYSQLI_ASSOC);

// Generate LaTeX content with escaped special characters
$latex_content = <<<LATEX
\documentclass[a4paper,12pt]{article}
\usepackage[margin=1in]{geometry}
\usepackage{booktabs}
\usepackage{array}
\usepackage[utf8]{inputenc}
\usepackage{times}

\begin{document}

\begin{center}
{\Huge Gallery Management Website}\\\vspace{10pt}
{\Large Receipt}\\\vspace{20pt}
\end{center}

\section*{Order Details}
\begin{tabular}{l l}
Order ID: & $order_id \\
Date: & $order[date] \\
\end{tabular}

\section*{Customer Information}
\begin{tabular}{l l}
Username: & \detokenize{$user['username']} \\
Email: & \detokenize{$user['email']} \\
Address: & \detokenize{$user['address']} \\
\end{tabular}

\section*{Items Purchased}
\begin{tabular}{l c c c}
\toprule
Item Name & Quantity & Price & Subtotal \\
\midrule
LATEX;

foreach ($items as $item) {
    $subtotal = $item['quantity'] * $item['price'];
    $item_name = str_replace(['&', '%', '$', '#', '_', '{', '}', '\\', '^'], ['\&', '\%', '\$', '\#', '\_', '\{', '\}', '\textbackslash', '\^'], $item['name']);
    $latex_content .= "$item_name & $item[quantity] & \$" . number_format($item['price'], 2) . " & \$" . number_format($subtotal, 2) . "\\\\\n";
}

$latex_content .= <<<'LATEX'
\midrule
\multicolumn{3}{r}{Total:} & \$order[total] \\
\bottomrule
\end{tabular}

\section*{Payment Details}
\begin{tabular}{l l}
Total Amount: & \$order[total] \\
Payment Method: & \detokenize{$order['status']} \\
\end{tabular}

\section*{Thank You!}
Thank you for your purchase. We appreciate your business!

\end{document}
LATEX;

// Use a project-specific temp directory
$temp_dir = __DIR__ . '/temp';
if (!file_exists($temp_dir)) {
    mkdir($temp_dir, 0777, true);
}
if (!is_writable($temp_dir)) {
    file_put_contents('error.log', date('Y-m-d H:i:s') . " - Temp directory not writable for order $order_id\n", FILE_APPEND);
    header("Location: profile.php?error=Server error. Please contact support.");
    exit();
}

// Save LaTeX to a temporary file
$latex_file = tempnam($temp_dir, 'receipt_') . '.tex';
if (!file_put_contents($latex_file, $latex_content)) {
    file_put_contents('error.log', date('Y-m-d H:i:s') . " - Failed to write LaTeX file for order $order_id\n", FILE_APPEND);
    header("Location: profile.php?error=Failed to generate receipt. Please try again.");
    exit();
}

// Compile LaTeX to PDF with explicit path and error logging
$latexmk_path = 'latexmk'; // Adjust if full path needed (e.g., 'C:\texlive\2023\bin\win32\latexmk')
$pdflatex_path = 'pdflatex'; // Adjust if full path needed (e.g., 'C:\texlive\2023\bin\win32\pdflatex')
$command = "$latexmk_path -pdf -quiet $latex_file 2>&1";
$output = [];
$return_var = 0;
exec($command, $output, $return_var);

if ($return_var !== 0) {
    file_put_contents('error.log', date('Y-m-d H:i:s') . " - latexmk failed for order $order_id: " . implode("\n", $output) . "\n", FILE_APPEND);
    $command = "$pdflatex_path -interaction=nonstopmode $latex_file 2>&1";
    exec($command, $output, $return_var);
    if ($return_var !== 0) {
        file_put_contents('error.log', date('Y-m-d H:i:s') . " - pdflatex failed for order $order_id: " . implode("\n", $output) . "\n", FILE_APPEND);
        // Fallback to HTML download with reset items
        header('Content-Type: text/html');
        header('Content-Disposition: attachment; filename="receipt_order_' . $order_id . '.html"');
        echo "<html><body><h1>Receipt (HTML Fallback)</h1><p>Order ID: $order_id</p><p>Date: $order[date]</p><p>Username: " . htmlspecialchars($user['username']) . "</p><p>Email: " . htmlspecialchars($user['email']) . "</p><p>Address: " . htmlspecialchars($user['address']) . "</p><h2>Items</h2><ul>";
        mysqli_data_seek($items_result, 0); // Reset pointer
        while ($item = $items_result->fetch_assoc()) {
            $subtotal = $item['quantity'] * $item['price'];
            echo "<li>" . htmlspecialchars($item['name']) . " - Qty: $item[quantity], Price: $" . number_format($item['price'], 2) . ", Subtotal: $" . number_format($subtotal, 2) . "</li>";
        }
        echo "</ul><p>Total: $" . number_format($order['total'], 2) . "</p><p>Payment Method: " . htmlspecialchars($order['status']) . "</p><p>Thank you!</p></body></html>";
        exit();
    }
}

// Get the PDF file path
$pdf_file = str_replace('.tex', '.pdf', $latex_file);

if (!file_exists($pdf_file)) {
    file_put_contents('error.log', date('Y-m-d H:i:s') . " - PDF file not found for order $order_id\n", FILE_APPEND);
    header("Location: profile.php?error=PDF generation failed. Please try again.");
    exit();
}

// Force download with proper headers
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="receipt_order_' . $order_id . '.pdf"');
header('Content-Length: ' . filesize($pdf_file));
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
readfile($pdf_file);

// Clean up temporary files
unlink($latex_file);
unlink($pdf_file);

$items_stmt->close();
$conn->close();
?>