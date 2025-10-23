--TEST--
SSD1306 fillEllipse() - Filled ellipses
--EXTENSIONS--
adafruit_gfx
ssd1306
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();

// Basic filled ellipse
$display->fillEllipse(30, 16, 15, 10, 1);
echo "Basic filled ellipse: OK\n";

// Circle (equal radii)
$display->fillEllipse(64, 16, 12, 12, 1);
echo "Filled circle: OK\n";

// Wide ellipse
$display->fillEllipse(100, 16, 20, 8, 1);
echo "Wide filled ellipse: OK\n";

// Tall ellipse
$display->fillEllipse(20, 16, 8, 14, 1);
echo "Tall filled ellipse: OK\n";

// Small filled ellipse
$display->fillEllipse(50, 16, 5, 3, 1);
echo "Small filled ellipse: OK\n";

// Very flat ellipse
$display->fillEllipse(80, 16, 25, 4, 1);
echo "Very flat ellipse: OK\n";

// Very tall ellipse
$display->fillEllipse(110, 16, 4, 15, 1);
echo "Very tall ellipse: OK\n";

// Different colors
$display->fillEllipse(30, 16, 15, 10, 0); // BLACK
echo "BLACK fill: OK\n";

$display->fillEllipse(64, 16, 15, 10, 2); // INVERSE
echo "INVERSE fill: OK\n";

echo "All fillEllipse tests passed\n";
?>
--EXPECT--
Basic filled ellipse: OK
Filled circle: OK
Wide filled ellipse: OK
Tall filled ellipse: OK
Small filled ellipse: OK
Very flat ellipse: OK
Very tall ellipse: OK
BLACK fill: OK
INVERSE fill: OK
All fillEllipse tests passed

