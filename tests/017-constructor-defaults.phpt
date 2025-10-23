--TEST--
SSD1306 constructor with default values
--FILE--
<?php
// Test with default values (only required params)
$display = new SSD1306(128, 64, '/dev/i2c-1');

echo "Width: " . $display->getDisplayWidth() . "\n";
echo "Height: " . $display->getDisplayHeight() . "\n";
echo "Device Path: " . $display->getDevicePath() . "\n";
echo "I2C Address: 0x" . dechex($display->getI2CAddress()) . "\n";
echo "Reset Pin: " . $display->getResetPin() . "\n";
echo "Wire Clock: " . $display->getWireClk() . " Hz\n";
echo "Restore Clock: " . $display->getRestoreClk() . " Hz\n";
echo "I2C FD < 0: " . ($display->getI2CFileDescriptor() < 0 ? 'yes' : 'no') . "\n";
?>
--EXPECT--
Width: 128
Height: 64
Device Path: /dev/i2c-1
I2C Address: 0x3d
Reset Pin: -1
Wire Clock: 400000 Hz
Restore Clock: 100000 Hz
I2C FD < 0: yes
