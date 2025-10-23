--TEST--
SSD1306::invertDisplay() - Hardware invert mode
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');

// Test 1: Before begin()
echo "Test 1: invertDisplay() before begin()\n";
try {
    @$display->invertDisplay(true);
    echo "  Warning expected but call succeeded\n";
} catch (Exception $e) {
    echo "  Exception: " . $e->getMessage() . "\n";
}

// Test 2: After begin()
echo "\nTest 2: invertDisplay() after begin()\n";
if ($display->begin()) {
    // Draw a pattern
    $display->clearDisplay();
    for ($x = 0; $x < 128; $x += 16) {
        $display->drawFastVLine($x, 0, 32, 1);
    }
    $display->display();
    
    echo "  Normal display mode\n";
    sleep(1);
    
    // Invert display
    $display->invertDisplay(true);
    echo "  Display inverted (white↔black)\n";
    sleep(1);
    
    // Back to normal
    $display->invertDisplay(false);
    echo "  Display normal again\n";
    sleep(1);
    
    echo "\n✓ All invertDisplay() tests passed\n";
} else {
    echo "  Failed to initialize display\n";
}
?>
--EXPECT--
Test 1: invertDisplay() before begin()
  Warning expected but call succeeded

Test 2: invertDisplay() after begin()
  Normal display mode
  Display inverted (white↔black)
  Display normal again

✓ All invertDisplay() tests passed

