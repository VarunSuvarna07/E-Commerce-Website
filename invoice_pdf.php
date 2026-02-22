<?php
require "fpdf/fpdf.php";
include "config/db.php";

$order_id = $_GET['order_id'];

// Fetch order
$order = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM orders WHERE id=$order_id")
);

// Fetch items
$items = mysqli_query($conn,
    "SELECT order_items.*, products.name
     FROM order_items
     JOIN products ON order_items.product_id = products.id
     WHERE order_items.order_id=$order_id"
);

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();

// Title
$pdf->SetFont("Arial", "B", 16);
$pdf->Cell(0, 10, "E-Commerce Invoice", 0, 1, "C");
$pdf->Ln(5);

// Order info
$pdf->SetFont("Arial", "", 12);
$pdf->Cell(0, 8, "Order ID: $order_id", 0, 1);
$pdf->Cell(0, 8, "Date: ".$order['created_at'], 0, 1);
$pdf->Ln(5);

// Table header
$pdf->SetFont("Arial", "B", 12);
$pdf->Cell(80, 8, "Product", 1);
$pdf->Cell(30, 8, "Qty", 1);
$pdf->Cell(40, 8, "Price", 1);
$pdf->Cell(40, 8, "Total", 1);
$pdf->Ln();

// Table rows
$pdf->SetFont("Arial", "", 12);
$total = 0;

while ($row = mysqli_fetch_assoc($items)) {
    $lineTotal = $row['price'] * $row['quantity'];
    $total += $lineTotal;

    $pdf->Cell(80, 8, $row['name'], 1);
    $pdf->Cell(30, 8, $row['quantity'], 1, 0, "C");
    $pdf->Cell(40, 8, "Rs. ".$row['price'], 1, 0, "R");
    $pdf->Cell(40, 8, "Rs. ".$lineTotal, 1, 0, "R");
    $pdf->Ln();
}

// Grand total
$pdf->SetFont("Arial", "B", 12);
$pdf->Cell(150, 10, "Grand Total", 1);
$pdf->Cell(40, 10, "Rs. ".$total, 1, 0, "R");

// Output PDF
$pdf->Output("I", "Invoice_Order_$order_id.pdf");
