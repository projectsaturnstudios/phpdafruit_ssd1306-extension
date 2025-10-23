--TEST--
SSD1306::getPixel() - Read pixel state from buffer
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');

// Test 1: Before begin()
echo "Test 1: getPixel() before begin()\n";
try {
    @$result = $display->getPixel(0, 0);
    echo "  Warning expected, result: " . ($result ? "true" : "false") . "\n";
} catch (Exception $e) {
    echo "  Exception: " . $e->getMessage() . "\n";
}

// Test 2: After begin()
echo "\nTest 2: getPixel() after begin()\n";
if ($display->begin()) {
    $display->clearDisplay();
    
    // Initially all pixels should be false
    $pixel = $display->getPixel(10, 10);
    echo "  Clear buffer pixel (10,10): " . ($pixel ? "true" : "false") . "\n";
    
    // Draw a pixel and read it back
    $display->drawPixel(10, 10, 1);
    $pixel = $display->getPixel(10, 10);
    echo "  After drawPixel WHITE (10,10): " . ($pixel ? "true" : "false") . "\n";
    
    // Clear the pixel and read it back
    $display->drawPixel(10, 10, 0);
    $pixel = $display->getPixel(10, 10);
    echo "  After drawPixel BLACK (10,10): " . ($pixel ? "true" : "false") . "\n";
    
    // Test 3: Bounds checking
    echo "\nTest 3: Bounds checking\n";
    $result = $display->getPixel(-1, 0);
    echo "  Out of bounds (-1, 0): " . ($result ? "true" : "false") . "\n";
    
    $result = $display->getPixel(0, -1);
    echo "  Out of bounds (0, -1): " . ($result ? "true" : "false") . "\n";
    
    $result = $display->getPixel(128, 0);
    echo "  Out of bounds (128, 0): " . ($result ? "true" : "false") . "\n";
    
    $result = $display->getPixel(0, 32);
    echo "  Out of bounds (0, 32): " . ($result ? "true" : "false") . "\n";
    
    // Test 4: Multiple pixels
    echo "\nTest 4: Multiple pixels\n";
    $display->clearDisplay();
    $display->drawPixel(0, 0, 1);
    $display->drawPixel(127, 0, 1);
    $display->drawPixel(0, 31, 1);
    $display->drawPixel(127, 31, 1);
    $display->drawPixel(64, 16, 1);
    
    echo "  Top-left (0,0): " . ($display->getPixel(0, 0) ? "true" : "false") . "\n";
    echo "  Top-right (127,0): " . ($display->getPixel(127, 0) ? "true" : "false") . "\n";
    echo "  Bottom-left (0,31): " . ($display->getPixel(0, 31) ? "true" : "false") . "\n";
    echo "  Bottom-right (127,31): " . ($display->getPixel(127, 31) ? "true" : "false") . "\n";
    echo "  Center (64,16): " . ($display->getPixel(64, 16) ? "true" : "false") . "\n";
    echo "  Empty (63,16): " . ($display->getPixel(63, 16) ? "true" : "false") . "\n";
    
    echo "\n✓ All getPixel() tests passed\n";
} else {
    echo "  Failed to initialize display\n";
}
?>
--EXPECT--
Test 1: getPixel() before begin()
  Warning expected, result: false

Test 2: getPixel() after begin()
  Clear buffer pixel (10,10): false
  After drawPixel WHITE (10,10): true
  After drawPixel BLACK (10,10): false

Test 3: Bounds checking
  Out of bounds (-1, 0): false
  Out of bounds (0, -1): false
  Out of bounds (128, 0): false
  Out of bounds (0, 32): false

Test 4: Multiple pixels
  Top-left (0,0): true
  Top-right (127,0): true
  Bottom-left (0,31): true
  Bottom-right (127,31): true
  Center (64,16): true
  Empty (63,16): false

✓ All getPixel() tests passed

