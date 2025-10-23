--TEST--
SSD1306 ssd1306_command() method
--FILE--
<?php
$display = new SSD1306(128, 64, '/dev/i2c-1');

// Test that ssd1306_command() can be called (will warn since I2C not open yet)
// Suppress the warning for this test
@$display->ssd1306_command(0xAE);  // DISPLAYOFF command
echo "Command sent (I2C not open, but method works)\n";

// Test parameter validation
try {
    $display->ssd1306_command(256);  // Out of range
    echo "ERROR: Should have thrown exception\n";
} catch (Exception $e) {
    echo "Caught expected exception for command > 255\n";
}

try {
    $display->ssd1306_command(-1);  // Out of range
    echo "ERROR: Should have thrown exception\n";
} catch (Exception $e) {
    echo "Caught expected exception for command < 0\n";
}

// Valid range tests
@$display->ssd1306_command(0);    // Min value
@$display->ssd1306_command(255);  // Max value
echo "Valid command range (0-255) accepted\n";
?>
--EXPECT--
Command sent (I2C not open, but method works)
Caught expected exception for command > 255
Caught expected exception for command < 0
Valid command range (0-255) accepted
