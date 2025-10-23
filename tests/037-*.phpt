--TEST--
SSD1306 drawCircleHelper() - Quarter-circle drawer for rounded corners
--EXTENSIONS--
adafruit_gfx
ssd1306
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();

// Test all four corner positions (cornername bitmask)
// 0x1 = top-left, 0x2 = top-right, 0x4 = bottom-right, 0x8 = bottom-left

// Top-left corner (0x1)
$display->drawCircleHelper(10, 10, 5, 0x1, 1);
echo "Top-left corner: OK\n";

// Top-right corner (0x2)
$display->drawCircleHelper(30, 10, 5, 0x2, 1);
echo "Top-right corner: OK\n";

// Bottom-right corner (0x4)
$display->drawCircleHelper(50, 20, 5, 0x4, 1);
echo "Bottom-right corner: OK\n";

// Bottom-left corner (0x8)
$display->drawCircleHelper(70, 20, 5, 0x8, 1);
echo "Bottom-left corner: OK\n";

// Multiple corners at once (0x3 = top-left + top-right)
$display->drawCircleHelper(90, 15, 5, 0x3, 1);
echo "Multiple corners: OK\n";

// All corners (0xF = all four)
$display->drawCircleHelper(110, 15, 5, 0xF, 1);
echo "All corners: OK\n";

// Different radius sizes
$display->drawCircleHelper(20, 25, 3, 0x1, 1);
echo "Small radius: OK\n";

$display->drawCircleHelper(40, 25, 8, 0x4, 1);
echo "Large radius: OK\n";

echo "All drawCircleHelper tests passed\n";
?>
--EXPECT--
Top-left corner: OK
Top-right corner: OK
Bottom-right corner: OK
Bottom-left corner: OK
Multiple corners: OK
All corners: OK
Small radius: OK
Large radius: OK
All drawCircleHelper tests passed

