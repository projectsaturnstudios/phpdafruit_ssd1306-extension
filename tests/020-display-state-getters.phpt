--TEST--
SSD1306 display state getters
--FILE--
<?php
$display = new SSD1306(128, 64, '/dev/i2c-1');

// VCC State should be 0 before begin()
echo "VCC State: " . $display->getVCCState() . "\n";

// Contrast should be 0 before begin()
echo "Contrast: " . $display->getContrast() . "\n";

// Buffer should not exist before begin()
echo "Has Buffer: " . ($display->hasBuffer() ? 'yes' : 'no') . "\n";
?>
--EXPECT--
VCC State: 0
Contrast: 0
Has Buffer: no
