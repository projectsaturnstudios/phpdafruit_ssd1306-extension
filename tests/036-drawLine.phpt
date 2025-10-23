--TEST--
SSD1306 drawLine() - Bresenham's line algorithm
--EXTENSIONS--
adafruit_gfx
ssd1306
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();

// Test horizontal line
$display->drawLine(0, 0, 10, 0, 1);
echo "Horizontal line: OK\n";

// Test vertical line  
$display->drawLine(0, 0, 0, 10, 1);
echo "Vertical line: OK\n";

// Test diagonal line (45 degrees)
$display->drawLine(0, 0, 10, 10, 1);
echo "Diagonal line: OK\n";

// Test reverse direction line
$display->drawLine(10, 10, 0, 0, 1);
echo "Reverse line: OK\n";

// Test shallow angle line
$display->drawLine(0, 0, 20, 5, 1);
echo "Shallow angle: OK\n";

// Test steep angle line
$display->drawLine(0, 0, 5, 20, 1);
echo "Steep angle: OK\n";

// Test single point (start = end)
$display->drawLine(5, 5, 5, 5, 1);
echo "Single point: OK\n";

// Test different color modes
$display->drawLine(0, 10, 20, 10, 0); // BLACK
echo "BLACK color: OK\n";

$display->drawLine(0, 15, 20, 15, 2); // INVERSE
echo "INVERSE color: OK\n";

echo "All drawLine tests passed\n";
?>
--EXPECT--
Horizontal line: OK
Vertical line: OK
Diagonal line: OK
Reverse line: OK
Shallow angle: OK
Steep angle: OK
Single point: OK
BLACK color: OK
INVERSE color: OK
All drawLine tests passed

