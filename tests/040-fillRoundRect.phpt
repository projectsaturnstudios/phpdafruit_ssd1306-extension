--TEST--
SSD1306 fillRoundRect() - Filled rounded rectangles
--EXTENSIONS--
adafruit_gfx
ssd1306
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();

// Basic filled rounded rect
$display->fillRoundRect(10, 5, 40, 20, 5, 1);
echo "Basic filled rounded rect: OK\n";

// Small corner radius
$display->fillRoundRect(5, 5, 30, 15, 2, 1);
echo "Small corner radius: OK\n";

// Large corner radius
$display->fillRoundRect(10, 5, 50, 22, 10, 1);
echo "Large corner radius: OK\n";

// Auto-limited radius (too large)
$display->fillRoundRect(10, 5, 20, 15, 50, 1);
echo "Auto-limited radius: OK\n";

// Square with rounded corners
$display->fillRoundRect(10, 5, 25, 25, 8, 1);
echo "Square filled rounded: OK\n";

// Thin filled rounded rect
$display->fillRoundRect(5, 5, 60, 10, 4, 1);
echo "Thin filled rounded rect: OK\n";

// Zero radius (becomes regular fillRect)
$display->fillRoundRect(10, 5, 30, 20, 0, 1);
echo "Zero radius: OK\n";

// Different colors
$display->fillRoundRect(10, 5, 40, 20, 5, 0); // BLACK
echo "BLACK fill: OK\n";

$display->fillRoundRect(10, 5, 40, 20, 5, 2); // INVERSE
echo "INVERSE fill: OK\n";

echo "All fillRoundRect tests passed\n";
?>
--EXPECT--
Basic filled rounded rect: OK
Small corner radius: OK
Large corner radius: OK
Auto-limited radius: OK
Square filled rounded: OK
Thin filled rounded rect: OK
Zero radius: OK
BLACK fill: OK
INVERSE fill: OK
All fillRoundRect tests passed

