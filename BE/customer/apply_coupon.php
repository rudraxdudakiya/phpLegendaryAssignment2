<?php
header('Content-Type: application/json');

// Example coupons and their discount percentages
$validCoupons = [
  "DISCOUNT10" => 0.10,  // 10% off
  "SALE20" => 0.20,      // 20% off
  "VIP30" => 0.30        // 30% off
];

// Get coupon code and cart total from POST
$couponCode = isset($_POST['coupon_code']) ? strtoupper(trim($_POST['coupon_code'])) : '';
$cartTotal = isset($_POST['cart_total']) ? floatval($_POST['cart_total']) : 0.0;

if (!$couponCode) {
  echo json_encode([
    'success' => false,
    'message' => 'No coupon code provided'
  ]);
  exit;
}

if ($cartTotal <= 0) {
  echo json_encode([
    'success' => false,
    'message' => 'Invalid cart total'
  ]);
  exit;
}

if (!array_key_exists($couponCode, $validCoupons)) {
  echo json_encode([
    'success' => false,
    'message' => 'Invalid coupon code'
  ]);
  exit;
}

$discountPercent = $validCoupons[$couponCode];
$discountAmount = $cartTotal * $discountPercent;
$finalPrice = $cartTotal - $discountAmount;
$estimatedDelivery = "Estimated delivery: 5-7 business days";

echo json_encode([
  'success' => true,
  'discount' => number_format($discountAmount, 2),
  'final_price' => number_format($finalPrice, 2),
  'estimated_delivery' => $estimatedDelivery
]);
