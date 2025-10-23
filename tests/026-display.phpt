--TEST--
SSD1306 display() method - push buffer to physical display
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');

// Test display() before begin() - should warn
$display->display();
echo "display() before begin() handled\n";

// Initialize and draw
if ($display->begin()) {
    echo "begin() successful\n";
    
    // Clear and draw a simple pattern
    $display->clearDisplay();
    
    // Draw X pattern
    for ($i = 0; $i < 32; $i++) {
        $display->drawPixel($i * 4, $i, 1);           // Diagonal down-right
        $display->drawPixel(127 - ($i * 4), $i, 1);   // Diagonal down-left
    }
    
    echo "Pattern drawn to buffer\n";
    
    // Push to display
    $display->display();
    echo "Buffer pushed to display successfully\n";
}
?>
--EXPECTF--
Warning: SSD1306::display(): Display buffer not allocated. Call begin() first. in %s on line %d
display() before begin() handled
begin() successful
Pattern drawn to buffer
Buffer pushed to display successfully
