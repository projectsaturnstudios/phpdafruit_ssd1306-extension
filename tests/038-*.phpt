--TEST--
SSD1306 fillCircleHelper() - Fill quarter-circles for rounded rects
--EXTENSIONS--
adafruit_gfx
ssd1306
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();

// Test both corner masks (corners bitmask)
// 1 = right side, 2 = left side

// Right side fill
$display->fillCircleHelper(20, 15, 8, 1, 0, 1);
echo "Right side fill: OK\n";

// Left side fill
$display->fillCircleHelper(50, 15, 8, 2, 0, 1);
echo "Left side fill: OK\n";

// Both sides (corners = 3)
$display->fillCircleHelper(80, 15, 8, 3, 0, 1);
echo "Both sides fill: OK\n";

// With delta offset
$display->fillCircleHelper(110, 15, 6, 3, 5, 1);
echo "With delta offset: OK\n";

// Different radius sizes
$display->fillCircleHelper(20, 28, 4, 1, 0, 1);
echo "Small radius fill: OK\n";

$display->fillCircleHelper(50, 28, 10, 2, 2, 1);
echo "Large radius with delta: OK\n";

echo "All fillCircleHelper tests passed\n";
?>
--EXPECT--
Right side fill: OK
Left side fill: OK
Both sides fill: OK
With delta offset: OK
Small radius fill: OK
Large radius with delta: OK
All fillCircleHelper tests passed

