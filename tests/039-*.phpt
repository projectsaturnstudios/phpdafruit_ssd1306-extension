--TEST--
SSD1306 drawRoundRect() - Draw rounded rectangles
--EXTENSIONS--
adafruit_gfx
ssd1306
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();

// Basic rounded rectangle
$display->drawRoundRect(5, 5, 40, 20, 5, 1);
echo "Basic rounded rect: OK\n";

// Small corners
$display->drawRoundRect(50, 5, 30, 20, 2, 1);
echo "Small corners: OK\n";

// Large corners
$display->drawRoundRect(85, 5, 35, 25, 10, 1);
echo "Large corners: OK\n";

// Auto-limit radius (radius larger than possible)
$display->drawRoundRect(10, 28, 20, 4, 10, 1);
echo "Auto-limited radius: OK\n";

// Square with rounded corners
$display->drawRoundRect(40, 26, 15, 15, 4, 1);
echo "Square rounded: OK\n";

// Thin rectangle
$display->drawRoundRect(60, 26, 50, 5, 2, 1);
echo "Thin rounded rect: OK\n";

echo "All drawRoundRect tests passed\n";
?>
--EXPECT--
Basic rounded rect: OK
Small corners: OK
Large corners: OK
Auto-limited radius: OK
Square rounded: OK
Thin rounded rect: OK
All drawRoundRect tests passed

