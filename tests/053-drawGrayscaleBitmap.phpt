--TEST--
SSD1306 drawGrayscaleBitmap() - Draw 8-bit grayscale bitmaps
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();
$display->clearDisplay();

// Grayscale bitmap: each element is a single byte grayscale value
// For monochrome displays like SSD1306, 0=off, non-zero=on
// Create an 8x8 gradient pattern
$gradient = [
    0, 0, 0, 0, 1, 1, 1, 1,
    0, 0, 0, 0, 1, 1, 1, 1,
    0, 0, 0, 0, 1, 1, 1, 1,
    0, 0, 0, 0, 1, 1, 1, 1,
    1, 1, 1, 1, 0, 0, 0, 0,
    1, 1, 1, 1, 0, 0, 0, 0,
    1, 1, 1, 1, 0, 0, 0, 0,
    1, 1, 1, 1, 0, 0, 0, 0,
];

// Test 1: Draw grayscale bitmap
$display->drawGrayscaleBitmap(0, 0, $gradient, 8, 8);
echo "Grayscale bitmap drawn at (0,0)\n";

// Test 2: Draw at different position
$display->drawGrayscaleBitmap(16, 0, $gradient, 8, 8);
echo "Grayscale bitmap drawn at (16,0)\n";

// Test 3: Draw vertical bars pattern
$bars = [
    1, 0, 1, 0, 1, 0, 1, 0,
    1, 0, 1, 0, 1, 0, 1, 0,
    1, 0, 1, 0, 1, 0, 1, 0,
    1, 0, 1, 0, 1, 0, 1, 0,
    1, 0, 1, 0, 1, 0, 1, 0,
    1, 0, 1, 0, 1, 0, 1, 0,
    1, 0, 1, 0, 1, 0, 1, 0,
    1, 0, 1, 0, 1, 0, 1, 0,
];
$display->drawGrayscaleBitmap(32, 0, $bars, 8, 8);
echo "Vertical bars pattern drawn at (32,0)\n";

$display->display();
echo "Displaying grayscale bitmaps for 5 seconds...\n";
sleep(5);
echo "drawGrayscaleBitmap completed successfully\n";
?>
--EXPECTF--
Grayscale bitmap drawn at (0,0)
Grayscale bitmap drawn at (16,0)
Vertical bars pattern drawn at (32,0)
Displaying grayscale bitmaps for 5 seconds...
drawGrayscaleBitmap completed successfully

