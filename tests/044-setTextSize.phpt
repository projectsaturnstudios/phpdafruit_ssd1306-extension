--TEST--
SSD1306 setTextSize() - Set text magnification size
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();

// Test with single parameter (uniform size)
$display->setTextSize(1);
echo "Text size set to 1x1\n";

// Test with two parameters (different x and y)
$display->setTextSize(2, 3);
echo "Text size set to 2x3\n";

// Test edge case - size 0 should default to 1
$display->setTextSize(0);
echo "Text size 0 handled (defaults to 1)\n";

// Test larger sizes
$display->setTextSize(5);
echo "Text size set to 5x5\n";

echo "setTextSize completed successfully\n";
?>
--EXPECT--
Text size set to 1x1
Text size set to 2x3
Text size 0 handled (defaults to 1)
Text size set to 5x5
setTextSize completed successfully

