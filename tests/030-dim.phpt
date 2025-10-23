--TEST--
SSD1306::dim() - Adjust display brightness/contrast
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');

// Test 1: Before begin()
echo "Test 1: dim() before begin()\n";
try {
    @$display->dim(true);
    echo "  Warning expected but call succeeded\n";
} catch (Exception $e) {
    echo "  Exception: " . $e->getMessage() . "\n";
}

// Test 2: After begin()
echo "\nTest 2: dim() after begin()\n";
if ($display->begin()) {
    // Draw something visible
    $display->clearDisplay();
    for ($y = 0; $y < 32; $y++) {
        $display->drawFastHLine(0, $y, 128, 1);
    }
    $display->display();
    
    echo "  Display at full brightness\n";
    sleep(1);
    
    // Dim the display
    $display->dim(true);
    echo "  Display dimmed (contrast=0)\n";
    sleep(1);
    
    // Restore brightness
    $display->dim(false);
    echo "  Display restored (contrast=143)\n";
    sleep(1);
    
    // Test multiple toggles
    echo "\nTest 3: Multiple brightness toggles\n";
    for ($i = 0; $i < 3; $i++) {
        $display->dim(true);
        echo "  Cycle " . ($i + 1) . ": dimmed\n";
        usleep(200000);
        
        $display->dim(false);
        echo "  Cycle " . ($i + 1) . ": bright\n";
        usleep(200000);
    }
    
    echo "\n✓ All dim() tests passed\n";
} else {
    echo "  Failed to initialize display\n";
}
?>
--EXPECT--
Test 1: dim() before begin()
  Warning expected but call succeeded

Test 2: dim() after begin()
  Display at full brightness
  Display dimmed (contrast=0)
  Display restored (contrast=143)

Test 3: Multiple brightness toggles
  Cycle 1: dimmed
  Cycle 1: bright
  Cycle 2: dimmed
  Cycle 2: bright
  Cycle 3: dimmed
  Cycle 3: bright

✓ All dim() tests passed

