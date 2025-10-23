/* This is a generated file, edit the .stub.php file instead.
 * Stub hash: eddc6fc1a764595f8f98ac8059f1732f6bb3218d */

ZEND_BEGIN_ARG_INFO_EX(arginfo_class_SSD1306___construct, 0, 0, 3)
	ZEND_ARG_TYPE_INFO(0, width, IS_LONG, 0)
	ZEND_ARG_TYPE_INFO(0, height, IS_LONG, 0)
	ZEND_ARG_TYPE_INFO(0, i2cDevicePath, IS_STRING, 0)
	ZEND_ARG_TYPE_INFO_WITH_DEFAULT_VALUE(0, rstPin, IS_LONG, 0, "-1")
	ZEND_ARG_TYPE_INFO_WITH_DEFAULT_VALUE(0, wireClk, IS_LONG, 0, "400000")
	ZEND_ARG_TYPE_INFO_WITH_DEFAULT_VALUE(0, restoreClk, IS_LONG, 0, "100000")
ZEND_END_ARG_INFO()

ZEND_BEGIN_ARG_WITH_RETURN_TYPE_INFO_EX(arginfo_class_SSD1306_getDevicePath, 0, 0, IS_STRING, 0)
ZEND_END_ARG_INFO()

ZEND_BEGIN_ARG_WITH_RETURN_TYPE_INFO_EX(arginfo_class_SSD1306_getI2CAddress, 0, 0, IS_LONG, 0)
ZEND_END_ARG_INFO()

#define arginfo_class_SSD1306_getI2CFileDescriptor arginfo_class_SSD1306_getI2CAddress

#define arginfo_class_SSD1306_getResetPin arginfo_class_SSD1306_getI2CAddress

#define arginfo_class_SSD1306_getWireClk arginfo_class_SSD1306_getI2CAddress

#define arginfo_class_SSD1306_getRestoreClk arginfo_class_SSD1306_getI2CAddress

#define arginfo_class_SSD1306_getVCCState arginfo_class_SSD1306_getI2CAddress

#define arginfo_class_SSD1306_getContrast arginfo_class_SSD1306_getI2CAddress

ZEND_BEGIN_ARG_WITH_RETURN_TYPE_INFO_EX(arginfo_class_SSD1306_hasBuffer, 0, 0, _IS_BOOL, 0)
ZEND_END_ARG_INFO()

ZEND_BEGIN_ARG_WITH_RETURN_TYPE_INFO_EX(arginfo_class_SSD1306_ssd1306_command, 0, 1, IS_VOID, 0)
	ZEND_ARG_TYPE_INFO(0, command, IS_LONG, 0)
ZEND_END_ARG_INFO()

ZEND_BEGIN_ARG_WITH_RETURN_TYPE_INFO_EX(arginfo_class_SSD1306_ssd1306_commandList, 0, 1, IS_VOID, 0)
	ZEND_ARG_TYPE_INFO(0, commands, IS_ARRAY, 0)
ZEND_END_ARG_INFO()

ZEND_BEGIN_ARG_WITH_RETURN_TYPE_INFO_EX(arginfo_class_SSD1306_begin, 0, 0, _IS_BOOL, 0)
	ZEND_ARG_TYPE_INFO_WITH_DEFAULT_VALUE(0, vccstate, IS_LONG, 0, "0x2")
	ZEND_ARG_TYPE_INFO_WITH_DEFAULT_VALUE(0, i2caddr, IS_LONG, 0, "0")
	ZEND_ARG_TYPE_INFO_WITH_DEFAULT_VALUE(0, reset, _IS_BOOL, 0, "true")
ZEND_END_ARG_INFO()

ZEND_BEGIN_ARG_WITH_RETURN_TYPE_INFO_EX(arginfo_class_SSD1306_clearDisplay, 0, 0, IS_VOID, 0)
ZEND_END_ARG_INFO()

ZEND_BEGIN_ARG_WITH_RETURN_TYPE_INFO_EX(arginfo_class_SSD1306_drawPixel, 0, 3, IS_VOID, 0)
	ZEND_ARG_TYPE_INFO(0, x, IS_LONG, 0)
	ZEND_ARG_TYPE_INFO(0, y, IS_LONG, 0)
	ZEND_ARG_TYPE_INFO(0, color, IS_LONG, 0)
ZEND_END_ARG_INFO()

#define arginfo_class_SSD1306_display arginfo_class_SSD1306_clearDisplay

ZEND_BEGIN_ARG_WITH_RETURN_TYPE_INFO_EX(arginfo_class_SSD1306_drawFastHLine, 0, 4, IS_VOID, 0)
	ZEND_ARG_TYPE_INFO(0, x, IS_LONG, 0)
	ZEND_ARG_TYPE_INFO(0, y, IS_LONG, 0)
	ZEND_ARG_TYPE_INFO(0, w, IS_LONG, 0)
	ZEND_ARG_TYPE_INFO(0, color, IS_LONG, 0)
ZEND_END_ARG_INFO()

ZEND_BEGIN_ARG_WITH_RETURN_TYPE_INFO_EX(arginfo_class_SSD1306_drawFastVLine, 0, 4, IS_VOID, 0)
	ZEND_ARG_TYPE_INFO(0, x, IS_LONG, 0)
	ZEND_ARG_TYPE_INFO(0, y, IS_LONG, 0)
	ZEND_ARG_TYPE_INFO(0, h, IS_LONG, 0)
	ZEND_ARG_TYPE_INFO(0, color, IS_LONG, 0)
ZEND_END_ARG_INFO()

ZEND_BEGIN_ARG_WITH_RETURN_TYPE_INFO_EX(arginfo_class_SSD1306_getPixel, 0, 2, _IS_BOOL, 0)
	ZEND_ARG_TYPE_INFO(0, x, IS_LONG, 0)
	ZEND_ARG_TYPE_INFO(0, y, IS_LONG, 0)
ZEND_END_ARG_INFO()

ZEND_BEGIN_ARG_WITH_RETURN_TYPE_INFO_EX(arginfo_class_SSD1306_dim, 0, 1, IS_VOID, 0)
	ZEND_ARG_TYPE_INFO(0, dim, _IS_BOOL, 0)
ZEND_END_ARG_INFO()

ZEND_BEGIN_ARG_WITH_RETURN_TYPE_INFO_EX(arginfo_class_SSD1306_invertDisplay, 0, 1, IS_VOID, 0)
	ZEND_ARG_TYPE_INFO(0, invert, _IS_BOOL, 0)
ZEND_END_ARG_INFO()

ZEND_BEGIN_ARG_WITH_RETURN_TYPE_INFO_EX(arginfo_class_SSD1306_startscrollright, 0, 2, IS_VOID, 0)
	ZEND_ARG_TYPE_INFO(0, start, IS_LONG, 0)
	ZEND_ARG_TYPE_INFO(0, stop, IS_LONG, 0)
ZEND_END_ARG_INFO()

#define arginfo_class_SSD1306_startscrollleft arginfo_class_SSD1306_startscrollright

#define arginfo_class_SSD1306_startscrolldiagright arginfo_class_SSD1306_startscrollright

#define arginfo_class_SSD1306_startscrolldiagleft arginfo_class_SSD1306_startscrollright

#define arginfo_class_SSD1306_stopscroll arginfo_class_SSD1306_clearDisplay


ZEND_METHOD(SSD1306, __construct);
ZEND_METHOD(SSD1306, getDevicePath);
ZEND_METHOD(SSD1306, getI2CAddress);
ZEND_METHOD(SSD1306, getI2CFileDescriptor);
ZEND_METHOD(SSD1306, getResetPin);
ZEND_METHOD(SSD1306, getWireClk);
ZEND_METHOD(SSD1306, getRestoreClk);
ZEND_METHOD(SSD1306, getVCCState);
ZEND_METHOD(SSD1306, getContrast);
ZEND_METHOD(SSD1306, hasBuffer);
ZEND_METHOD(SSD1306, ssd1306_command);
ZEND_METHOD(SSD1306, ssd1306_commandList);
ZEND_METHOD(SSD1306, begin);
ZEND_METHOD(SSD1306, clearDisplay);
ZEND_METHOD(SSD1306, drawPixel);
ZEND_METHOD(SSD1306, display);
ZEND_METHOD(SSD1306, drawFastHLine);
ZEND_METHOD(SSD1306, drawFastVLine);
ZEND_METHOD(SSD1306, getPixel);
ZEND_METHOD(SSD1306, dim);
ZEND_METHOD(SSD1306, invertDisplay);
ZEND_METHOD(SSD1306, startscrollright);
ZEND_METHOD(SSD1306, startscrollleft);
ZEND_METHOD(SSD1306, startscrolldiagright);
ZEND_METHOD(SSD1306, startscrolldiagleft);
ZEND_METHOD(SSD1306, stopscroll);


static const zend_function_entry class_SSD1306_methods[] = {
	ZEND_ME(SSD1306, __construct, arginfo_class_SSD1306___construct, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, getDevicePath, arginfo_class_SSD1306_getDevicePath, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, getI2CAddress, arginfo_class_SSD1306_getI2CAddress, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, getI2CFileDescriptor, arginfo_class_SSD1306_getI2CFileDescriptor, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, getResetPin, arginfo_class_SSD1306_getResetPin, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, getWireClk, arginfo_class_SSD1306_getWireClk, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, getRestoreClk, arginfo_class_SSD1306_getRestoreClk, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, getVCCState, arginfo_class_SSD1306_getVCCState, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, getContrast, arginfo_class_SSD1306_getContrast, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, hasBuffer, arginfo_class_SSD1306_hasBuffer, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, ssd1306_command, arginfo_class_SSD1306_ssd1306_command, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, ssd1306_commandList, arginfo_class_SSD1306_ssd1306_commandList, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, begin, arginfo_class_SSD1306_begin, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, clearDisplay, arginfo_class_SSD1306_clearDisplay, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, drawPixel, arginfo_class_SSD1306_drawPixel, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, display, arginfo_class_SSD1306_display, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, drawFastHLine, arginfo_class_SSD1306_drawFastHLine, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, drawFastVLine, arginfo_class_SSD1306_drawFastVLine, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, getPixel, arginfo_class_SSD1306_getPixel, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, dim, arginfo_class_SSD1306_dim, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, invertDisplay, arginfo_class_SSD1306_invertDisplay, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, startscrollright, arginfo_class_SSD1306_startscrollright, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, startscrollleft, arginfo_class_SSD1306_startscrollleft, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, startscrolldiagright, arginfo_class_SSD1306_startscrolldiagright, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, startscrolldiagleft, arginfo_class_SSD1306_startscrolldiagleft, ZEND_ACC_PUBLIC)
	ZEND_ME(SSD1306, stopscroll, arginfo_class_SSD1306_stopscroll, ZEND_ACC_PUBLIC)
	ZEND_FE_END
};

static zend_class_entry *register_class_SSD1306(zend_class_entry *class_entry_AdafruitGFX)
{
	zend_class_entry ce, *class_entry;

	INIT_CLASS_ENTRY(ce, "SSD1306", class_SSD1306_methods);
	class_entry = zend_register_internal_class_ex(&ce, class_entry_AdafruitGFX);

	return class_entry;
}
