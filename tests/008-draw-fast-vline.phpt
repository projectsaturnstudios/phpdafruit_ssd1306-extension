--TEST--
AdafruitGFX drawFastVLine
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();

// Test public vertical line drawing
$display->drawFastVLine(10, 0, 20, 1);
$display->drawFastVLine(50, 5, 20, 1);

echo "drawFastVLine completed successfully\n";
?>
--EXPECT--
drawFastVLine completed successfully
