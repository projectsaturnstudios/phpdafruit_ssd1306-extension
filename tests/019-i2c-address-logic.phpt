--TEST--
SSD1306 I2C address logic based on height
--FILE--
<?php
// 128x32 should get 0x3C
$display32 = new SSD1306(128, 32, '/dev/i2c-1');
echo "128x32 Address: 0x" . dechex($display32->getI2CAddress()) . "\n";

// 128x64 should get 0x3D
$display64 = new SSD1306(128, 64, '/dev/i2c-1');
echo "128x64 Address: 0x" . dechex($display64->getI2CAddress()) . "\n";

// 96x16 should get 0x3D
$display16 = new SSD1306(96, 16, '/dev/i2c-1');
echo "96x16 Address: 0x" . dechex($display16->getI2CAddress()) . "\n";
?>
--EXPECT--
128x32 Address: 0x3c
128x64 Address: 0x3d
96x16 Address: 0x3d
