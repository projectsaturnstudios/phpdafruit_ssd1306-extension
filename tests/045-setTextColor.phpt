--TEST--
SSD1306 setTextColor() - Set text color with optional background
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();

// Test with single parameter (transparent background)
$display->setTextColor(1);
echo "Text color set to 1 (white) with transparent background\n";

// Test with two parameters (opaque background)
$display->setTextColor(1, 0);
echo "Text color set to 1 (white) with 0 (black) background\n";

// Test inverted colors
$display->setTextColor(0, 1);
echo "Text color set to 0 (black) with 1 (white) background\n";

// Test back to normal
$display->setTextColor(1);
echo "Text color reset to 1 (white)\n";

echo "setTextColor completed successfully\n";
?>
--EXPECTF--
Text color set to 1 (white) with transparent background
Text color set to 1 (white) with 0 (black) background
Text color set to 0 (black) with 1 (white) background
Text color reset to 1 (white)
setTextColor completed successfully

