--TEST--
SSD1306 write() - Write single characters with cursor tracking
--SKIPIF--
<?php
if (!extension_loaded("ssd1306")) {
    die("skip SSD1306 extension not loaded");
}
if (!file_exists('/dev/i2c-7')) {
    die("skip I2C device not found");
}
?>
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();
$display->clearDisplay();

// Test write with simple character
echo "Writing 'Hello World!'...\n";
$display->setFont(null);  // Must set font first!
$display->setCursor(0, 0);
$display->setTextColor(1, 0);

// Write "Hello World!"
foreach (str_split("Hello World!") as $char) {
    $display->write(ord($char));
}
echo "Text written\n";

// Write on second line
$display->setCursor(0, 10);
foreach (str_split("Bitmap Test") as $char) {
    $display->write(ord($char));
}
echo "Second line written\n";

$display->display();
echo "Displaying for 5 seconds...\n";
sleep(5);
echo "Display updated\n";
?>
--EXPECTF--
Writing 'Hello World!'...
Text written
Second line written
Displaying for 5 seconds...
Display updated
