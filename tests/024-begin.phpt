--TEST--
SSD1306 begin() method - initialization and buffer allocation
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');

// Check initial state
echo "Before begin():\n";
echo "  I2C FD: " . $display->getI2CFileDescriptor() . "\n";
echo "  Has Buffer: " . ($display->hasBuffer() ? 'yes' : 'no') . "\n";
echo "  VCC State: " . $display->getVCCState() . "\n";

// Initialize display
if ($display->begin()) {
    echo "\nbegin() returned true\n";
    
    echo "\nAfter begin():\n";
    echo "  I2C FD: " . $display->getI2CFileDescriptor() . " (should be > 0)\n";
    echo "  Has Buffer: " . ($display->hasBuffer() ? 'yes' : 'no') . "\n";
    echo "  VCC State: " . $display->getVCCState() . " (should be 2 = SWITCHCAPVCC)\n";
    echo "  Contrast: " . $display->getContrast() . " (should be set)\n";
} else {
    echo "begin() failed\n";
}

// Test with custom parameters
$display2 = new SSD1306(128, 32, '/dev/i2c-7');
if ($display2->begin(0x01, 0x3C, false)) {
    echo "\nCustom begin() params work\n";
    echo "  VCC State: " . $display2->getVCCState() . " (should be 1 = EXTERNALVCC)\n";
    printf("  I2C Address: 0x%x (should be 0x3C)\n", $display2->getI2CAddress());
}
?>
--EXPECTF--
Before begin():
  I2C FD: %s
  Has Buffer: no
  VCC State: 0

begin() returned true

After begin():
  I2C FD: %s (should be > 0)
  Has Buffer: yes
  VCC State: 2 (should be 2 = SWITCHCAPVCC)
  Contrast: %s (should be set)

Custom begin() params work
  VCC State: 1 (should be 1 = EXTERNALVCC)
  I2C Address: 0x3c (should be 0x3C)
