--TEST--
SSD1306 clearDisplay() method
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');

// Test clearDisplay() before begin() - should warn
$display->clearDisplay();
echo "clearDisplay() before begin() handled\n";

// After begin(), clearDisplay() should work
if ($display->begin()) {
    echo "begin() successful\n";
    
    // hasBuffer should now return true
    if ($display->hasBuffer()) {
        echo "Buffer allocated\n";
    }
    
    // Clear display should work now
    $display->clearDisplay();
    echo "clearDisplay() after begin() works\n";
}
?>
--EXPECTF--
Warning: SSD1306::clearDisplay(): Display buffer not allocated. Call begin() first. in %s on line %d
clearDisplay() before begin() handled
begin() successful
Buffer allocated
clearDisplay() after begin() works
