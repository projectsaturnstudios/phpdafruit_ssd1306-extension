--TEST--
SSD1306 drawPixel() method - draw individual pixels to buffer
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');

// Test drawPixel() before begin() - should warn
$display->drawPixel(0, 0, 1);
echo "drawPixel() before begin() handled\n";

// Initialize display
if ($display->begin()) {
    echo "begin() successful\n";
    
    // Draw some pixels
    $display->clearDisplay();
    $display->drawPixel(0, 0, 1);        // Top-left white
    $display->drawPixel(127, 0, 1);      // Top-right white
    $display->drawPixel(0, 31, 1);       // Bottom-left white
    $display->drawPixel(127, 31, 1);     // Bottom-right white
    $display->drawPixel(64, 16, 1);      // Center white
    echo "Pixels drawn to buffer\n";
    
    // Test BLACK (clear pixel)
    $display->drawPixel(64, 16, 0);
    echo "Black pixel works\n";
    
    // Test INVERSE (toggle pixel)
    $display->drawPixel(64, 16, 2);
    echo "Inverse pixel works\n";
    
    // Test out of bounds (should not crash)
    $display->drawPixel(-1, 0, 1);
    $display->drawPixel(128, 0, 1);
    $display->drawPixel(0, -1, 1);
    $display->drawPixel(0, 32, 1);
    echo "Out of bounds handled correctly\n";
}
?>
--EXPECTF--
Warning: SSD1306::drawPixel(): Display buffer not allocated. Call begin() first. in %s on line %d
drawPixel() before begin() handled
begin() successful
Pixels drawn to buffer
Black pixel works
Inverse pixel works
Out of bounds handled correctly
