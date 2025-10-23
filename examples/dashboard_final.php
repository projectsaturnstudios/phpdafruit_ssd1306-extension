#!/usr/bin/env php8.3
<?php
/**
 * Final Dashboard Demo
 * Top 8px: Status icon row
 * Bottom 24px: Content area
 */

$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();

// Status icons (8x8)
$icons = [
    'wifi' => [0b00000000, 0b00011000, 0b00100100, 0b01000010, 0b10011001, 0b00100100, 0b00000000, 0b00011000],
    'battery' => [0b01111110, 0b10000001, 0b10111101, 0b10111101, 0b10111101, 0b10111101, 0b10000001, 0b01111110],
    'ok' => [0b00000000, 0b00000001, 0b00000010, 0b10000100, 0b01001000, 0b00110000, 0b00000000, 0b00000000],
];

echo "Dashboard Demo - 3 states\n\n";

// State 1: System OK
echo "State 1: All systems normal\n";
$display->clearDisplay();

// Icon row
$display->drawBitmap(0, 0, $icons['wifi'], 8, 8, 1);
$display->drawBitmap(12, 0, $icons['battery'], 8, 8, 1);
$display->drawBitmap(24, 0, $icons['ok'], 8, 8, 1);
$display->drawFastHLine(0, 8, 128, 1);

// Content area - using drawChar for reliability
$display->setTextSize(1, 1);
$display->setTextColor(1, 0);

// Line 1
$x = 2;
foreach (str_split("CPU: 45%") as $char) {
    $display->drawChar($x, 12, ord($char), 1, 0, 1, 1);
    $x += 6;
}

// Line 2
$x = 2;
foreach (str_split("MEM: 2.1GB") as $char) {
    $display->drawChar($x, 22, ord($char), 1, 0, 1, 1);
    $x += 6;
}

$display->display();
sleep(4);

// State 2: High load with bar graph
echo "State 2: High load visualization\n";
$display->clearDisplay();

$display->drawBitmap(0, 0, $icons['wifi'], 8, 8, 1);
$display->drawBitmap(12, 0, $icons['battery'], 8, 8, 1);
$display->drawBitmap(24, 0, $icons['ok'], 8, 8, 1);
$display->drawFastHLine(0, 8, 128, 1);

// Title
$x = 2;
foreach (str_split("LOAD:") as $char) {
    $display->drawChar($x, 12, ord($char), 1, 0, 1, 1);
    $x += 6;
}

// Bar graph at y=22
$display->fillRect(2, 22, 25, 8, 1);   // 100%
$display->fillRect(30, 24, 20, 6, 1);  // 75%
$display->fillRect(53, 26, 15, 4, 1);  // 50%
$display->fillRect(71, 28, 10, 2, 1);  // 25%

$display->display();
sleep(4);

// State 3: Alert with big text
echo "State 3: Alert message\n";
$display->clearDisplay();

$display->drawBitmap(0, 0, $icons['wifi'], 8, 8, 1);
$display->drawBitmap(12, 0, $icons['battery'], 8, 8, 1);
$display->drawFastHLine(0, 8, 128, 1);

// Big alert text
$display->setTextSize(2, 2);
$x = 5;
foreach (str_split("ALERT") as $char) {
    $display->drawChar($x, 14, ord($char), 1, 0, 2, 2);
    $x += 12;
}

$display->display();
sleep(4);

$display->clearDisplay();
$display->display();

echo "\n=== Dashboard Demo Complete ===\n";
echo "Layout: 8px icon row + 24px content area\n";
echo "All bitmap and text functions working!\n";
?>

