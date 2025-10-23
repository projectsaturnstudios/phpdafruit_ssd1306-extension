--TEST--
AdafruitGFX writePixel
--FILE--
<?php
$display = new SSD1306(128, 64, '/dev/i2c-1');

$display->writePixel(10, 10, 1);
$display->writePixel(0, 0, 1);
$display->writePixel(127, 63, 0);

echo "writePixel completed successfully\n";
?>
--EXPECT--
writePixel completed successfully
