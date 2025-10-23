--TEST--
AdafruitGFX drawFastHLine
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();

// Test public horizontal line drawing
$display->drawFastHLine(0, 10, 20, 1);
$display->drawFastHLine(10, 20, 50, 1);

echo "drawFastHLine completed successfully\n";
?>
--EXPECT--
drawFastHLine completed successfully
