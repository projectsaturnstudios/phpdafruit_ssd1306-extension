--TEST--
SSD1306 basic getters functionality
--FILE--
<?php
$display = new SSD1306(128, 64, '/dev/i2c-1');

echo "Width: " . $display->getDisplayWidth() . "\n";
echo "Height: " . $display->getDisplayHeight() . "\n";
$size = $display->getDisplaySize();
echo "Size: [" . $size[0] . ", " . $size[1] . "]\n";
echo "Device: " . $display->getDevicePath() . "\n";
?>
--EXPECT--
Width: 128
Height: 64
Size: [128, 64]
Device: /dev/i2c-1
