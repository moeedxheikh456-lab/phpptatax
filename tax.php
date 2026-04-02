$phoneModel = "iPhone 15";
$basePrice = 200000;
$isImported = true;

if ($isImported) {
    $tax = $basePrice * 0.20; // 20% tax
} else {
    $tax = 0;
}

$finalPrice = $basePrice + $tax;

echo "<h1>The final price for the $phoneModel is Rs. $finalPrice</h1>";

?>
<?php
echo "PHP is working";
?>
