--TEST--
SSD1306 ssd1306_commandList() method
--FILE--
<?php
$display = new SSD1306(128, 64, '/dev/i2c-1');

// Test empty array
$display->ssd1306_commandList([]);
echo "Empty array handled correctly\n";

// Test single command
@$display->ssd1306_commandList([0xAE]);
echo "Single command sent\n";

// Test multiple commands (suppress warnings since I2C not open)
@$display->ssd1306_commandList([0xAE, 0xD5, 0x80, 0xA8, 0x3F]);
echo "Multiple commands sent\n";

// Test parameter validation - invalid command
try {
    $display->ssd1306_commandList([0x00, 256, 0x10]);
    echo "ERROR: Should have thrown exception\n";
} catch (Exception $e) {
    echo "Caught expected exception for command > 255\n";
}

try {
    $display->ssd1306_commandList([0x00, -1, 0x10]);
    echo "ERROR: Should have thrown exception\n";
} catch (Exception $e) {
    echo "Caught expected exception for command < 0\n";
}

// Test valid range
@$display->ssd1306_commandList([0, 128, 255]);
echo "Valid command range accepted\n";
?>
--EXPECT--
Empty array handled correctly
Single command sent
Multiple commands sent
Caught expected exception for command > 255
Caught expected exception for command < 0
Valid command range accepted
