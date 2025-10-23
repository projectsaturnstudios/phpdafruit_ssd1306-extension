--TEST--
SSD1306 constructor with custom values
--FILE--
<?php
// Test with all custom parameters
$display = new SSD1306(128, 32, '/dev/i2c-0', 17, 800000, 200000);

echo "Width: " . $display->getDisplayWidth() . "\n";
echo "Height: " . $display->getDisplayHeight() . "\n";
echo "Device Path: " . $display->getDevicePath() . "\n";
echo "I2C Address: 0x" . dechex($display->getI2CAddress()) . "\n";
echo "Reset Pin: " . $display->getResetPin() . "\n";
echo "Wire Clock: " . $display->getWireClk() . " Hz\n";
echo "Restore Clock: " . $display->getRestoreClk() . " Hz\n";
?>
--EXPECT--
Width: 128
Height: 32
Device Path: /dev/i2c-0
I2C Address: 0x3c
Reset Pin: 17
Wire Clock: 800000 Hz
Restore Clock: 200000 Hz
