/* php-ssd1306-i2c extension for PHP (c) 2025 Project Saturn Studios */

#include "php.h"
#include "php_ini.h"
#include "ext/standard/info.h"
#include "zend_exceptions.h"
#include "php_ssd1306.h"
#include "../php-adafruit-gfx/php_adafruit_gfx.h"  /* Need parent struct definition */
#include <stdint.h>
#include <string.h>
#include <unistd.h>
#include <stdlib.h>
#include <fcntl.h>
#include <sys/ioctl.h>
#include <linux/i2c-dev.h>
#include <errno.h>

/* Modern PHP uses ZEND_COMPILE_DL_EXT, define old-style macro for compatibility */
#if defined(ZEND_COMPILE_DL_EXT) && !defined(COMPILE_DL_SSD1306)
#define COMPILE_DL_SSD1306 1
#endif

/* For compatibility with older PHP versions */
#ifndef ZEND_PARSE_PARAMETERS_NONE
#define ZEND_PARSE_PARAMETERS_NONE() \
	ZEND_PARSE_PARAMETERS_START(0, 0) \
	ZEND_PARSE_PARAMETERS_END()
#endif

/* SSD1306 Command Defines (from Adafruit_SSD1306.h) */
#define SSD1306_MEMORYMODE 0x20
#define SSD1306_COLUMNADDR 0x21
#define SSD1306_PAGEADDR 0x22
#define SSD1306_SETCONTRAST 0x81
#define SSD1306_CHARGEPUMP 0x8D
#define SSD1306_SEGREMAP 0xA0
#define SSD1306_DISPLAYALLON_RESUME 0xA4
#define SSD1306_DISPLAYALLON 0xA5
#define SSD1306_NORMALDISPLAY 0xA6
#define SSD1306_INVERTDISPLAY 0xA7
#define SSD1306_SETMULTIPLEX 0xA8
#define SSD1306_DISPLAYOFF 0xAE
#define SSD1306_DISPLAYON 0xAF
#define SSD1306_COMSCANINC 0xC0
#define SSD1306_COMSCANDEC 0xC8
#define SSD1306_SETDISPLAYOFFSET 0xD3
#define SSD1306_SETDISPLAYCLOCKDIV 0xD5
#define SSD1306_SETPRECHARGE 0xD9
#define SSD1306_SETCOMPINS 0xDA
#define SSD1306_SETVCOMDETECT 0xDB
#define SSD1306_SETLOWCOLUMN 0x00
#define SSD1306_SETHIGHCOLUMN 0x10
#define SSD1306_SETSTARTLINE 0x40
#define SSD1306_EXTERNALVCC 0x01
#define SSD1306_SWITCHCAPVCC 0x02
#define SSD1306_RIGHT_HORIZONTAL_SCROLL 0x26
#define SSD1306_LEFT_HORIZONTAL_SCROLL 0x27
#define SSD1306_VERTICAL_AND_RIGHT_HORIZONTAL_SCROLL 0x29
#define SSD1306_VERTICAL_AND_LEFT_HORIZONTAL_SCROLL 0x2A
#define SSD1306_DEACTIVATE_SCROLL 0x2E
#define SSD1306_ACTIVATE_SCROLL 0x2F
#define SSD1306_SET_VERTICAL_SCROLL_AREA 0xA3

/* AdafruitGFX class entry - local static pointer for runtime lookup */
static zend_class_entry *parent_adafruit_gfx_ce = NULL;

/* Internal helper functions */
static void ssd1306_command1(ssd1306_object *intern, uint8_t c);
static void ssd1306_commandList(ssd1306_object *intern, const uint8_t *commands, size_t count);
static void drawFastHLineInternal(ssd1306_object *intern, int16_t x, int16_t y, int16_t w, uint16_t color);
static void drawFastVLineInternal(ssd1306_object *intern, int16_t x, int16_t __y, int16_t __h, uint16_t color);

/* Forward declarations */
PHP_METHOD(SSD1306, __construct);
PHP_METHOD(SSD1306, ssd1306_command);
PHP_METHOD(SSD1306, ssd1306_commandList);
PHP_METHOD(SSD1306, getDevicePath);
PHP_METHOD(SSD1306, getI2CAddress);
PHP_METHOD(SSD1306, getI2CFileDescriptor);
PHP_METHOD(SSD1306, getResetPin);
PHP_METHOD(SSD1306, getWireClk);
PHP_METHOD(SSD1306, getRestoreClk);
PHP_METHOD(SSD1306, getVCCState);
PHP_METHOD(SSD1306, getContrast);
PHP_METHOD(SSD1306, hasBuffer);
PHP_METHOD(SSD1306, clearDisplay);
PHP_METHOD(SSD1306, begin);
PHP_METHOD(SSD1306, drawPixel);
PHP_METHOD(SSD1306, display);
PHP_METHOD(SSD1306, drawFastHLine);
PHP_METHOD(SSD1306, drawFastVLine);
PHP_METHOD(SSD1306, getPixel);
PHP_METHOD(SSD1306, dim);
PHP_METHOD(SSD1306, invertDisplay);
PHP_METHOD(SSD1306, startscrollright);
PHP_METHOD(SSD1306, startscrollleft);
PHP_METHOD(SSD1306, startscrolldiagright);
PHP_METHOD(SSD1306, startscrolldiagleft);
PHP_METHOD(SSD1306, stopscroll);

/* Include generated arginfo */
#include "ssd1306_arginfo.h"

/* Class entry */
zend_class_entry *ssd1306_ce;

/* Object handlers */
static zend_object_handlers ssd1306_object_handlers;

/* ========================================================================
 * LOW-LEVEL I2C COMMUNICATION FUNCTIONS
 * ======================================================================== */

/*!
    @brief  Send a single command byte to SSD1306 over I2C.
            This is an internal helper function.
    @param  intern  Pointer to ssd1306_object
    @param  c       Command byte to send
    @return None (void).
    @note   This assumes I2C device is already open and configured.
*/
static void ssd1306_command1(ssd1306_object *intern, uint8_t c)
{
    if (!intern || !intern->data) {
        return;
    }
    
    /* Check if I2C is open */
    if (intern->data->i2c_fd < 0) {
        php_error_docref(NULL, E_WARNING, "I2C device not open. Call begin() first.");
        return;
    }
    
    /* I2C write: control byte (0x00 = command) followed by command byte */
    uint8_t buf[2];
    buf[0] = 0x00;  /* Co = 0, D/C = 0 (command mode) */
    buf[1] = c;     /* Command byte */
    
    if (write(intern->data->i2c_fd, buf, 2) != 2) {
        php_error_docref(NULL, E_WARNING, "Failed to write I2C command: %s", strerror(errno));
    }
}

/*!
    @brief  Send a list of commands to SSD1306 over I2C.
            This is an internal helper function used for initialization sequences.
    @param  intern    Pointer to ssd1306_object
    @param  commands  Array of command bytes to send
    @param  count     Number of commands in the array
    @return None (void).
    @note   This sends each command sequentially using ssd1306_command1().
*/
static void ssd1306_commandList(ssd1306_object *intern, const uint8_t *commands, size_t count)
{
    if (!intern || !commands) {
        return;
    }
    
    /* Send each command in sequence */
    for (size_t i = 0; i < count; i++) {
        ssd1306_command1(intern, commands[i]);
    }
}

/* Create handler for SSD1306 */
static zend_object *ssd1306_create_object(zend_class_entry *ce)
{
    ssd1306_object *intern;
    
    /* Allocate memory for object wrapper */
    intern = zend_object_alloc(sizeof(ssd1306_object), ce);
    
    /* Initialize PHP object */
    zend_object_std_init(&intern->std, ce);
    object_properties_init(&intern->std, ce);
    
    /* Allocate C data structure - parent GFX data is embedded within it */
    intern->data = emalloc(sizeof(ssd1306_object_data));
    
    /* Initialize embedded parent GFX data with defaults */
    intern->data->gfx.WIDTH = 0;
    intern->data->gfx.HEIGHT = 0;
    intern->data->gfx._width = 0;
    intern->data->gfx._height = 0;
    intern->data->gfx.cursor_x = 0;
    intern->data->gfx.cursor_y = 0;
    intern->data->gfx.textcolor = 0xFFFF;
    intern->data->gfx.textbgcolor = 0xFFFF;
    intern->data->gfx.textsize_x = 1;
    intern->data->gfx.textsize_y = 1;
    intern->data->gfx.rotation = 0;
    intern->data->gfx.wrap = true;
    intern->data->gfx._cp437 = false;
    intern->data->gfx.gfx_font = false;
    intern->data->gfx.gfxFont = NULL;
    
    /* Initialize SSD1306-specific fields */
    intern->data->i2c_device = NULL;
    intern->data->i2c_fd = -1;
    intern->data->i2c_addr = 0x3C;       /* Default, will be set in constructor */
    intern->data->rst_pin = -1;          /* No reset pin by default */
    intern->data->wire_clk = 400000;     /* 400 KHz I2C during transfers */
    intern->data->restore_clk = 100000;  /* 100 KHz I2C after transfers */
    intern->data->vccstate = 0;          /* Set by begin() */
    intern->data->contrast = 0;          /* Set by begin() */
    intern->data->buffer = NULL;         /* Allocated by begin() */
    
    /* Set custom handlers */
    intern->std.handlers = &ssd1306_object_handlers;
    
    return &intern->std;
}

/* Free handler */
static void ssd1306_free_object(zend_object *object)
{
    ssd1306_object *intern = ssd1306_fetch_object(object);
    
    if (intern->data) {
        /* Free I2C device path if allocated */
        if (intern->data->i2c_device) {
            efree(intern->data->i2c_device);
            intern->data->i2c_device = NULL;
        }
        
        /* Free display buffer if allocated */
        if (intern->data->buffer) {
            efree(intern->data->buffer);
            intern->data->buffer = NULL;
        }
        
        /* Close I2C file descriptor if open */
        if (intern->data->i2c_fd >= 0) {
            close(intern->data->i2c_fd);
            intern->data->i2c_fd = -1;
        }
        
        /* Free SSD1306 data structure (parent GFX data is embedded, so freed automatically) */
        efree(intern->data);
        intern->data = NULL;
    }
    
    zend_object_std_dtor(&intern->std);
}

/* Constructor: new SSD1306($width, $height, $i2cDevicePath, $rstPin, $wireClk, $restoreClk) */
PHP_METHOD(SSD1306, __construct)
{
    zend_long width, height;
    char *i2c_device;
    size_t i2c_device_len;
    zend_long rst_pin = -1;
    zend_long wire_clk = 400000;
    zend_long restore_clk = 100000;
    
    ZEND_PARSE_PARAMETERS_START(3, 6)
        Z_PARAM_LONG(width)
        Z_PARAM_LONG(height)
        Z_PARAM_STRING(i2c_device, i2c_device_len)
        Z_PARAM_OPTIONAL
        Z_PARAM_LONG(rst_pin)
        Z_PARAM_LONG(wire_clk)
        Z_PARAM_LONG(restore_clk)
    ZEND_PARSE_PARAMETERS_END();
    
    /* Validate parameters */
    if (width <= 0 || height <= 0) {
        zend_throw_exception(zend_ce_exception, 
            "Width and height must be greater than 0", 0);
        RETURN_THROWS();
    }
    
    if (i2c_device_len == 0) {
        zend_throw_exception(zend_ce_exception, 
            "I2C device path cannot be empty", 0);
        RETURN_THROWS();
    }
    
    /* Get our object */
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    
    /* Initialize parent GFX dimensions (matches what parent constructor would do) */
    intern->data->gfx.WIDTH = (int16_t)width;
    intern->data->gfx.HEIGHT = (int16_t)height;
    intern->data->gfx._width = (int16_t)width;
    intern->data->gfx._height = (int16_t)height;
    
    /* Store I2C device path */
    intern->data->i2c_device = estrdup(i2c_device);
    
    /* Store reset pin */
    intern->data->rst_pin = (int8_t)rst_pin;
    
    /* Store I2C clock speeds */
    intern->data->wire_clk = (uint32_t)wire_clk;
    intern->data->restore_clk = (uint32_t)restore_clk;
    
    /* Set I2C address based on height (matching Adafruit logic) */
    /* 0x3C for 128x32, 0x3D for all others */
    intern->data->i2c_addr = (height == 32) ? 0x3C : 0x3D;
}

/* Method: getDevicePath() */
PHP_METHOD(SSD1306, getDevicePath)
{
    ZEND_PARSE_PARAMETERS_NONE();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    
    if (intern->data->i2c_device) {
        RETURN_STRING(intern->data->i2c_device);
    } else {
        RETURN_EMPTY_STRING();
    }
}

/* Method: getI2CAddress() */
PHP_METHOD(SSD1306, getI2CAddress)
{
    ZEND_PARSE_PARAMETERS_NONE();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    RETURN_LONG(intern->data->i2c_addr);
}

/* Method: getI2CFileDescriptor() */
PHP_METHOD(SSD1306, getI2CFileDescriptor)
{
    ZEND_PARSE_PARAMETERS_NONE();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    RETURN_LONG(intern->data->i2c_fd);
}

/* Method: getResetPin() */
PHP_METHOD(SSD1306, getResetPin)
{
    ZEND_PARSE_PARAMETERS_NONE();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    RETURN_LONG(intern->data->rst_pin);
}

/* Method: getWireClk() */
PHP_METHOD(SSD1306, getWireClk)
{
    ZEND_PARSE_PARAMETERS_NONE();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    RETURN_LONG(intern->data->wire_clk);
}

/* Method: getRestoreClk() */
PHP_METHOD(SSD1306, getRestoreClk)
{
    ZEND_PARSE_PARAMETERS_NONE();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    RETURN_LONG(intern->data->restore_clk);
}

/* Method: getVCCState() */
PHP_METHOD(SSD1306, getVCCState)
{
    ZEND_PARSE_PARAMETERS_NONE();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    RETURN_LONG(intern->data->vccstate);
}

/* Method: getContrast() */
PHP_METHOD(SSD1306, getContrast)
{
    ZEND_PARSE_PARAMETERS_NONE();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    RETURN_LONG(intern->data->contrast);
}

/* Method: hasBuffer() */
PHP_METHOD(SSD1306, hasBuffer)
{
    ZEND_PARSE_PARAMETERS_NONE();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    RETURN_BOOL(intern->data->buffer != NULL);
}

/* Method: ssd1306_command() - Public command sender */
PHP_METHOD(SSD1306, ssd1306_command)
{
    zend_long command;
    
    ZEND_PARSE_PARAMETERS_START(1, 1)
        Z_PARAM_LONG(command)
    ZEND_PARSE_PARAMETERS_END();
    
    if (command < 0 || command > 255) {
        zend_throw_exception(zend_ce_exception, 
            "Command must be between 0 and 255", 0);
        RETURN_THROWS();
    }
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    
    /* Send the command using our internal helper */
    ssd1306_command1(intern, (uint8_t)command);
}

/* Method: ssd1306_commandList() - Public command list sender */
PHP_METHOD(SSD1306, ssd1306_commandList)
{
    zval *commands_array;
    
    ZEND_PARSE_PARAMETERS_START(1, 1)
        Z_PARAM_ARRAY(commands_array)
    ZEND_PARSE_PARAMETERS_END();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    HashTable *ht = Z_ARRVAL_P(commands_array);
    uint32_t count = zend_hash_num_elements(ht);
    
    if (count == 0) {
        return;
    }
    
    /* Allocate temporary buffer for commands */
    uint8_t *commands = (uint8_t *)emalloc(count * sizeof(uint8_t));
    uint32_t i = 0;
    zval *val;
    
    /* Extract commands from PHP array */
    ZEND_HASH_FOREACH_VAL(ht, val) {
        zend_long cmd = zval_get_long(val);
        if (cmd < 0 || cmd > 255) {
            efree(commands);
            zend_throw_exception(zend_ce_exception, 
                "All commands must be between 0 and 255", 0);
            RETURN_THROWS();
        }
        commands[i++] = (uint8_t)cmd;
    } ZEND_HASH_FOREACH_END();
    
    /* Send all commands using internal helper */
    ssd1306_commandList(intern, commands, count);
    
    /* Free temporary buffer */
    efree(commands);
}

/* Method: clearDisplay() - Clear display buffer (set all pixels to 0) */
PHP_METHOD(SSD1306, clearDisplay)
{
    ZEND_PARSE_PARAMETERS_NONE();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    
    /* Check if buffer is allocated */
    if (!intern->data->buffer) {
        php_error_docref(NULL, E_WARNING, "Display buffer not allocated. Call begin() first.");
        return;
    }
    
    /* Clear the buffer */
    size_t buffer_size = intern->data->gfx._width * ((intern->data->gfx._height + 7) / 8);
    memset(intern->data->buffer, 0, buffer_size);
}

/* Method: begin() - Initialize display, allocate buffer, configure hardware */
PHP_METHOD(SSD1306, begin)
{
    zend_long vccstate = SSD1306_SWITCHCAPVCC;
    zend_long i2caddr = 0;
    zend_bool reset = 1;
    
    ZEND_PARSE_PARAMETERS_START(0, 3)
        Z_PARAM_OPTIONAL
        Z_PARAM_LONG(vccstate)
        Z_PARAM_LONG(i2caddr)
        Z_PARAM_BOOL(reset)
    ZEND_PARSE_PARAMETERS_END();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    
    /* Allocate display buffer if not already allocated */
    if (!intern->data->buffer) {
        size_t buffer_size = intern->data->gfx._width * ((intern->data->gfx._height + 7) / 8);
        intern->data->buffer = (uint8_t *)emalloc(buffer_size);
        if (!intern->data->buffer) {
            RETURN_FALSE;
        }
    }
    
    /* Clear the buffer */
    size_t buffer_size = intern->data->gfx._width * ((intern->data->gfx._height + 7) / 8);
    memset(intern->data->buffer, 0, buffer_size);
    
    /* Store VCC state */
    intern->data->vccstate = (uint8_t)vccstate;
    
    /* Set I2C address if specified, otherwise use default */
    if (i2caddr != 0) {
        intern->data->i2c_addr = (uint8_t)i2caddr;
    }
    /* Note: i2c_addr was already set in constructor based on height */
    
    /* Open I2C device */
    intern->data->i2c_fd = open(intern->data->i2c_device, O_RDWR);
    if (intern->data->i2c_fd < 0) {
        php_error_docref(NULL, E_WARNING, "Failed to open I2C device %s: %s", 
            intern->data->i2c_device, strerror(errno));
        efree(intern->data->buffer);
        intern->data->buffer = NULL;
        RETURN_FALSE;
    }
    
    /* Set I2C slave address */
    if (ioctl(intern->data->i2c_fd, I2C_SLAVE, intern->data->i2c_addr) < 0) {
        php_error_docref(NULL, E_WARNING, "Failed to set I2C slave address 0x%02X: %s",
            intern->data->i2c_addr, strerror(errno));
        close(intern->data->i2c_fd);
        intern->data->i2c_fd = -1;
        efree(intern->data->buffer);
        intern->data->buffer = NULL;
        RETURN_FALSE;
    }
    
    /* TODO: Handle reset pin if specified and reset=true */
    /* This would require GPIO access which we'll skip for now */
    
    /* Init sequence (from Adafruit_SSD1306.cpp) */
    uint8_t init1[] = {
        SSD1306_DISPLAYOFF,
        SSD1306_SETDISPLAYCLOCKDIV,
        0x80,
        SSD1306_SETMULTIPLEX
    };
    ssd1306_commandList(intern, init1, sizeof(init1));
    ssd1306_command1(intern, intern->data->gfx._height - 1);
    
    uint8_t init2[] = {
        SSD1306_SETDISPLAYOFFSET,
        0x0,
        SSD1306_SETSTARTLINE | 0x0,
        SSD1306_CHARGEPUMP
    };
    ssd1306_commandList(intern, init2, sizeof(init2));
    
    ssd1306_command1(intern, (vccstate == SSD1306_EXTERNALVCC) ? 0x10 : 0x14);
    
    uint8_t init3[] = {
        SSD1306_MEMORYMODE,
        0x00,
        SSD1306_SEGREMAP | 0x1,
        SSD1306_COMSCANDEC
    };
    ssd1306_commandList(intern, init3, sizeof(init3));
    
    /* Configure COM pins and contrast based on display size */
    uint8_t comPins = 0x02;
    uint8_t contrast = 0x8F;
    
    if (intern->data->gfx._width == 128 && intern->data->gfx._height == 32) {
        comPins = 0x02;
        contrast = 0x8F;
    } else if (intern->data->gfx._width == 128 && intern->data->gfx._height == 64) {
        comPins = 0x12;
        contrast = (vccstate == SSD1306_EXTERNALVCC) ? 0x9F : 0xCF;
    } else if (intern->data->gfx._width == 96 && intern->data->gfx._height == 16) {
        comPins = 0x02;
        contrast = (vccstate == SSD1306_EXTERNALVCC) ? 0x10 : 0xAF;
    } else if (intern->data->gfx._width == 64 && intern->data->gfx._height == 32) {
        comPins = 0x12;
        contrast = (vccstate == SSD1306_EXTERNALVCC) ? 0x10 : 0xCF;
    }
    
    ssd1306_command1(intern, SSD1306_SETCOMPINS);
    ssd1306_command1(intern, comPins);
    ssd1306_command1(intern, SSD1306_SETCONTRAST);
    ssd1306_command1(intern, contrast);
    
    /* Store contrast for later use */
    intern->data->contrast = contrast;
    
    ssd1306_command1(intern, SSD1306_SETPRECHARGE);
    ssd1306_command1(intern, (vccstate == SSD1306_EXTERNALVCC) ? 0x22 : 0xF1);
    
    uint8_t init5[] = {
        SSD1306_SETVCOMDETECT,
        0x40,
        SSD1306_DISPLAYALLON_RESUME,
        SSD1306_NORMALDISPLAY,
        SSD1306_DEACTIVATE_SCROLL,
        SSD1306_DISPLAYON
    };
    ssd1306_commandList(intern, init5, sizeof(init5));
    
    RETURN_TRUE;
}

/* Method: drawPixel() - Set/clear/invert a single pixel in buffer */
PHP_METHOD(SSD1306, drawPixel)
{
    zend_long x, y, color;
    
    ZEND_PARSE_PARAMETERS_START(3, 3)
        Z_PARAM_LONG(x)
        Z_PARAM_LONG(y)
        Z_PARAM_LONG(color)
    ZEND_PARSE_PARAMETERS_END();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    
    /* Check if buffer is allocated */
    if (!intern->data->buffer) {
        php_error_docref(NULL, E_WARNING, "Display buffer not allocated. Call begin() first.");
        return;
    }
    
    /* Bounds checking */
    if (x < 0 || x >= intern->data->gfx._width || y < 0 || y >= intern->data->gfx._height) {
        return; // Silently ignore out-of-bounds pixels (Adafruit behavior)
    }
    
    /* Calculate buffer position (column-major, Y/8 gives byte row) */
    int16_t buffer_pos = x + (y / 8) * intern->data->gfx._width;
    uint8_t bit_mask = 1 << (y & 7);
    
    /* Apply color */
    switch (color) {
        case 1: // WHITE - set bit
            intern->data->buffer[buffer_pos] |= bit_mask;
            break;
        case 0: // BLACK - clear bit
            intern->data->buffer[buffer_pos] &= ~bit_mask;
            break;
        case 2: // INVERSE - toggle bit
            intern->data->buffer[buffer_pos] ^= bit_mask;
            break;
    }
}

/* Method: display() - Push buffer to physical display via I2C */
PHP_METHOD(SSD1306, display)
{
    ZEND_PARSE_PARAMETERS_NONE();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    
    /* Check if buffer is allocated */
    if (!intern->data->buffer) {
        php_error_docref(NULL, E_WARNING, "Display buffer not allocated. Call begin() first.");
        return;
    }
    
    /* Check if I2C is open */
    if (intern->data->i2c_fd < 0) {
        php_error_docref(NULL, E_WARNING, "I2C device not open. Call begin() first.");
        return;
    }
    
    /* Set column and page address (full screen) */
    uint8_t dlist1[] = {
        SSD1306_PAGEADDR,
        0,      // Page start address
        0xFF,   // Page end (not really, but works)
        SSD1306_COLUMNADDR
    };
    ssd1306_commandList(intern, dlist1, sizeof(dlist1));
    
    /* Set column start/end based on width */
    if (intern->data->gfx._width == 64) {
        ssd1306_command1(intern, 0x20);              // Column start (offset for 64-wide)
        ssd1306_command1(intern, 0x20 + intern->data->gfx._width - 1); // Column end
    } else {
        ssd1306_command1(intern, 0);                 // Column start
        ssd1306_command1(intern, intern->data->gfx._width - 1); // Column end
    }
    
    /* Send buffer data to display */
    uint16_t count = intern->data->gfx._width * ((intern->data->gfx._height + 7) / 8);
    uint8_t *ptr = intern->data->buffer;
    
    /* I2C write with data mode control byte */
    while (count > 0) {
        /* Determine chunk size (I2C buffer limit minus control byte) */
        uint16_t chunk = (count > 31) ? 31 : count;
        
        /* Build I2C packet: control byte + data */
        uint8_t *packet = (uint8_t *)emalloc(chunk + 1);
        packet[0] = 0x40;  /* Co = 0, D/C = 1 (data mode) */
        memcpy(packet + 1, ptr, chunk);
        
        /* Send packet */
        if (write(intern->data->i2c_fd, packet, chunk + 1) != (ssize_t)(chunk + 1)) {
            efree(packet);
            php_error_docref(NULL, E_WARNING, "Failed to write display data: %s", strerror(errno));
            return;
        }
        
        efree(packet);
        ptr += chunk;
        count -= chunk;
    }
}

/* Internal: drawFastHLineInternal() - Optimized horizontal line (no rotation) */
static void drawFastHLineInternal(ssd1306_object *intern, int16_t x, int16_t y, int16_t w, uint16_t color)
{
    if (!intern || !intern->data || !intern->data->buffer) {
        return;
    }
    
    /* Bounds checking */
    if (y < 0 || y >= intern->data->gfx._height) {
        return;
    }
    
    /* Clip left */
    if (x < 0) {
        w += x;
        x = 0;
    }
    
    /* Clip right */
    if ((x + w) > intern->data->gfx._width) {
        w = intern->data->gfx._width - x;
    }
    
    if (w <= 0) {
        return;
    }
    
    /* Calculate buffer position and bit mask */
    uint8_t *pBuf = &intern->data->buffer[(y / 8) * intern->data->gfx._width + x];
    uint8_t mask = 1 << (y & 7);
    
    /* Apply color to all pixels in line */
    switch (color) {
        case 1: // WHITE - set bits
            while (w--) {
                *pBuf++ |= mask;
            }
            break;
        case 0: // BLACK - clear bits
            mask = ~mask;
            while (w--) {
                *pBuf++ &= mask;
            }
            break;
        case 2: // INVERSE - toggle bits
            while (w--) {
                *pBuf++ ^= mask;
            }
            break;
    }
}

/* Method: drawFastHLine() - Draw horizontal line (with rotation support) */
PHP_METHOD(SSD1306, drawFastHLine)
{
    zend_long x, y, w, color;
    
    ZEND_PARSE_PARAMETERS_START(4, 4)
        Z_PARAM_LONG(x)
        Z_PARAM_LONG(y)
        Z_PARAM_LONG(w)
        Z_PARAM_LONG(color)
    ZEND_PARSE_PARAMETERS_END();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    
    /* Check if buffer is allocated */
    if (!intern->data->buffer) {
        php_error_docref(NULL, E_WARNING, "Display buffer not allocated. Call begin() first.");
        return;
    }
    
    /* For now, no rotation support - just call internal directly */
    /* TODO: Add rotation support from AdafruitGFX if needed */
    drawFastHLineInternal(intern, (int16_t)x, (int16_t)y, (int16_t)w, (uint16_t)color);
}

/* Internal: drawFastVLineInternal() - Optimized vertical line with byte operations */
static void drawFastVLineInternal(ssd1306_object *intern, int16_t x, int16_t __y, int16_t __h, uint16_t color)
{
    if (!intern || !intern->data || !intern->data->buffer) {
        return;
    }
    
    /* Bounds checking for X */
    if (x < 0 || x >= intern->data->gfx._width) {
        return;
    }
    
    /* Clip top */
    if (__y < 0) {
        __h += __y;
        __y = 0;
    }
    
    /* Clip bottom */
    if ((__y + __h) > intern->data->gfx._height) {
        __h = intern->data->gfx._height - __y;
    }
    
    if (__h <= 0) {
        return;
    }
    
    /* Use local byte registers for faster operation */
    uint8_t y = __y;
    uint8_t h = __h;
    uint8_t *pBuf = &intern->data->buffer[(y / 8) * intern->data->gfx._width + x];
    
    /* Handle first partial byte if line doesn't start on byte boundary */
    uint8_t mod = (y & 7);
    if (mod) {
        /* Mask off the high n bits we want to set */
        mod = 8 - mod;
        
        /* Premask lookup table for performance */
        static const uint8_t premask[8] = {0x00, 0x80, 0xC0, 0xE0, 0xF0, 0xF8, 0xFC, 0xFE};
        uint8_t mask = premask[mod];
        
        /* Adjust mask if we're not going to reach end of this byte */
        if (h < mod) {
            mask &= (0xFF >> (mod - h));
        }
        
        switch (color) {
            case 1: // WHITE
                *pBuf |= mask;
                break;
            case 0: // BLACK
                *pBuf &= ~mask;
                break;
            case 2: // INVERSE
                *pBuf ^= mask;
                break;
        }
        pBuf += intern->data->gfx._width;
    }
    
    if (h >= mod) {
        h -= mod;
        
        /* Write solid bytes while we can (8 rows at a time) */
        if (h >= 8) {
            if (color == 2) { // INVERSE
                do {
                    *pBuf ^= 0xFF;
                    pBuf += intern->data->gfx._width;
                    h -= 8;
                } while (h >= 8);
            } else {
                uint8_t val = (color != 0) ? 0xFF : 0x00;
                do {
                    *pBuf = val;
                    pBuf += intern->data->gfx._width;
                    h -= 8;
                } while (h >= 8);
            }
        }
        
        /* Handle final partial byte if necessary */
        if (h) {
            mod = h & 7;
            /* Postmask lookup table */
            static const uint8_t postmask[8] = {0x00, 0x01, 0x03, 0x07, 0x0F, 0x1F, 0x3F, 0x7F};
            uint8_t mask = postmask[mod];
            
            switch (color) {
                case 1: // WHITE
                    *pBuf |= mask;
                    break;
                case 0: // BLACK
                    *pBuf &= ~mask;
                    break;
                case 2: // INVERSE
                    *pBuf ^= mask;
                    break;
            }
        }
    }
}

/* Method: drawFastVLine() - Draw vertical line (with rotation support) */
PHP_METHOD(SSD1306, drawFastVLine)
{
    zend_long x, y, h, color;
    
    ZEND_PARSE_PARAMETERS_START(4, 4)
        Z_PARAM_LONG(x)
        Z_PARAM_LONG(y)
        Z_PARAM_LONG(h)
        Z_PARAM_LONG(color)
    ZEND_PARSE_PARAMETERS_END();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    
    /* Check if buffer is allocated */
    if (!intern->data->buffer) {
        php_error_docref(NULL, E_WARNING, "Display buffer not allocated. Call begin() first.");
        return;
    }
    
    /* For now, no rotation support - just call internal directly */
    /* TODO: Add rotation support from AdafruitGFX if needed */
    drawFastVLineInternal(intern, (int16_t)x, (int16_t)y, (int16_t)h, (uint16_t)color);
}

/* Method: getPixel() - Read pixel state from buffer */
PHP_METHOD(SSD1306, getPixel)
{
    zend_long x, y;
    
    ZEND_PARSE_PARAMETERS_START(2, 2)
        Z_PARAM_LONG(x)
        Z_PARAM_LONG(y)
    ZEND_PARSE_PARAMETERS_END();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    
    /* Check if buffer is allocated */
    if (!intern->data->buffer) {
        php_error_docref(NULL, E_WARNING, "Display buffer not allocated. Call begin() first.");
        RETURN_FALSE;
    }
    
    /* Check bounds */
    if (x < 0 || x >= intern->data->gfx._width || y < 0 || y >= intern->data->gfx._height) {
        RETURN_FALSE; // Out of bounds returns false
    }
    
    /* TODO: Add rotation support if needed - for now, no rotation */
    /* Calculate buffer position and check bit */
    int16_t buffer_pos = x + (y / 8) * intern->data->gfx._width;
    uint8_t bit_mask = 1 << (y & 7);
    
    /* Return true if pixel is set, false if clear */
    RETURN_BOOL(intern->data->buffer[buffer_pos] & bit_mask);
}

/* Method: dim() - Adjust display brightness/contrast */
PHP_METHOD(SSD1306, dim)
{
    zend_bool dim;
    
    ZEND_PARSE_PARAMETERS_START(1, 1)
        Z_PARAM_BOOL(dim)
    ZEND_PARSE_PARAMETERS_END();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    
    /* Check if display is initialized */
    if (intern->data->i2c_fd < 0) {
        php_error_docref(NULL, E_WARNING, "I2C device not opened. Call begin() first.");
        return;
    }
    
    /* Send contrast command
     * If dim=true, set contrast to 0 (dimmest)
     * If dim=false, set contrast to stored value (brightness set by begin())
     */
    ssd1306_command1(intern, SSD1306_SETCONTRAST);
    ssd1306_command1(intern, dim ? 0 : intern->data->contrast);
}

/* Method: invertDisplay() - Hardware display invert mode */
PHP_METHOD(SSD1306, invertDisplay)
{
    zend_bool invert;
    
    ZEND_PARSE_PARAMETERS_START(1, 1)
        Z_PARAM_BOOL(invert)
    ZEND_PARSE_PARAMETERS_END();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    
    /* Check if display is initialized */
    if (intern->data->i2c_fd < 0) {
        php_error_docref(NULL, E_WARNING, "I2C device not opened. Call begin() first.");
        return;
    }
    
    /* Send invert command
     * SSD1306_INVERTDISPLAY (0xA7) - Invert display (white becomes black, black becomes white)
     * SSD1306_NORMALDISPLAY (0xA6) - Normal display mode
     */
    ssd1306_command1(intern, invert ? SSD1306_INVERTDISPLAY : SSD1306_NORMALDISPLAY);
}

/* Method: startscrollright() - Activate right horizontal scroll */
PHP_METHOD(SSD1306, startscrollright)
{
    zend_long start, stop;
    
    ZEND_PARSE_PARAMETERS_START(2, 2)
        Z_PARAM_LONG(start)
        Z_PARAM_LONG(stop)
    ZEND_PARSE_PARAMETERS_END();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    
    /* Check if display is initialized */
    if (intern->data->i2c_fd < 0) {
        php_error_docref(NULL, E_WARNING, "I2C device not opened. Call begin() first.");
        return;
    }
    
    /* Send scroll right command sequence */
    ssd1306_command1(intern, SSD1306_RIGHT_HORIZONTAL_SCROLL);
    ssd1306_command1(intern, 0x00); // Dummy byte
    ssd1306_command1(intern, (uint8_t)start); // Start page
    ssd1306_command1(intern, 0x00); // Time interval between each scroll step (0 = 5 frames)
    ssd1306_command1(intern, (uint8_t)stop); // End page
    ssd1306_command1(intern, 0x00); // Dummy byte
    ssd1306_command1(intern, 0xFF); // Dummy byte
    ssd1306_command1(intern, SSD1306_ACTIVATE_SCROLL);
}

/* Method: startscrollleft() - Activate left horizontal scroll */
PHP_METHOD(SSD1306, startscrollleft)
{
    zend_long start, stop;
    
    ZEND_PARSE_PARAMETERS_START(2, 2)
        Z_PARAM_LONG(start)
        Z_PARAM_LONG(stop)
    ZEND_PARSE_PARAMETERS_END();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    
    /* Check if display is initialized */
    if (intern->data->i2c_fd < 0) {
        php_error_docref(NULL, E_WARNING, "I2C device not opened. Call begin() first.");
        return;
    }
    
    /* Send scroll left command sequence */
    ssd1306_command1(intern, SSD1306_LEFT_HORIZONTAL_SCROLL);
    ssd1306_command1(intern, 0x00); // Dummy byte
    ssd1306_command1(intern, (uint8_t)start); // Start page
    ssd1306_command1(intern, 0x00); // Time interval
    ssd1306_command1(intern, (uint8_t)stop); // End page
    ssd1306_command1(intern, 0x00); // Dummy byte
    ssd1306_command1(intern, 0xFF); // Dummy byte
    ssd1306_command1(intern, SSD1306_ACTIVATE_SCROLL);
}

/* Method: startscrolldiagright() - Activate diagonal right scroll */
PHP_METHOD(SSD1306, startscrolldiagright)
{
    zend_long start, stop;
    
    ZEND_PARSE_PARAMETERS_START(2, 2)
        Z_PARAM_LONG(start)
        Z_PARAM_LONG(stop)
    ZEND_PARSE_PARAMETERS_END();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    
    /* Check if display is initialized */
    if (intern->data->i2c_fd < 0) {
        php_error_docref(NULL, E_WARNING, "I2C device not opened. Call begin() first.");
        return;
    }
    
    /* Send vertical scroll area command */
    ssd1306_command1(intern, SSD1306_SET_VERTICAL_SCROLL_AREA);
    ssd1306_command1(intern, 0x00); // Top fixed area (rows)
    ssd1306_command1(intern, (uint8_t)intern->data->gfx._height); // Scrolling area height
    
    /* Send diagonal scroll right command sequence */
    ssd1306_command1(intern, SSD1306_VERTICAL_AND_RIGHT_HORIZONTAL_SCROLL);
    ssd1306_command1(intern, 0x00); // Dummy byte
    ssd1306_command1(intern, (uint8_t)start); // Start page
    ssd1306_command1(intern, 0x00); // Time interval
    ssd1306_command1(intern, (uint8_t)stop); // End page
    ssd1306_command1(intern, 0x01); // Vertical scrolling offset (1 row per step)
    ssd1306_command1(intern, SSD1306_ACTIVATE_SCROLL);
}

/* Method: startscrolldiagleft() - Activate diagonal left scroll */
PHP_METHOD(SSD1306, startscrolldiagleft)
{
    zend_long start, stop;
    
    ZEND_PARSE_PARAMETERS_START(2, 2)
        Z_PARAM_LONG(start)
        Z_PARAM_LONG(stop)
    ZEND_PARSE_PARAMETERS_END();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    
    /* Check if display is initialized */
    if (intern->data->i2c_fd < 0) {
        php_error_docref(NULL, E_WARNING, "I2C device not opened. Call begin() first.");
        return;
    }
    
    /* Send vertical scroll area command */
    ssd1306_command1(intern, SSD1306_SET_VERTICAL_SCROLL_AREA);
    ssd1306_command1(intern, 0x00); // Top fixed area (rows)
    ssd1306_command1(intern, (uint8_t)intern->data->gfx._height); // Scrolling area height
    
    /* Send diagonal scroll left command sequence */
    ssd1306_command1(intern, SSD1306_VERTICAL_AND_LEFT_HORIZONTAL_SCROLL);
    ssd1306_command1(intern, 0x00); // Dummy byte
    ssd1306_command1(intern, (uint8_t)start); // Start page
    ssd1306_command1(intern, 0x00); // Time interval
    ssd1306_command1(intern, (uint8_t)stop); // End page
    ssd1306_command1(intern, 0x01); // Vertical scrolling offset (1 row per step)
    ssd1306_command1(intern, SSD1306_ACTIVATE_SCROLL);
}

/* Method: stopscroll() - Deactivate scrolling */
PHP_METHOD(SSD1306, stopscroll)
{
    ZEND_PARSE_PARAMETERS_NONE();
    
    ssd1306_object *intern = Z_SSD1306_P(ZEND_THIS);
    
    /* Check if display is initialized */
    if (intern->data->i2c_fd < 0) {
        php_error_docref(NULL, E_WARNING, "I2C device not opened. Call begin() first.");
        return;
    }
    
    /* Send deactivate scroll command */
    ssd1306_command1(intern, SSD1306_DEACTIVATE_SCROLL);
}

/* Module initialization */
PHP_MINIT_FUNCTION(ssd1306)
{
    /* Look up AdafruitGFX class entry at runtime */
    parent_adafruit_gfx_ce = zend_hash_str_find_ptr(CG(class_table), "adafruitgfx", sizeof("adafruitgfx") - 1);
    if (!parent_adafruit_gfx_ce) {
        php_error_docref(NULL, E_ERROR, "AdafruitGFX class not found. Make sure GFX extension is loaded first.");
        return FAILURE;
    }
    
    /* Register SSD1306 class extending AdafruitGFX */
    ssd1306_ce = register_class_SSD1306(parent_adafruit_gfx_ce);
    
    memcpy(&ssd1306_object_handlers, zend_get_std_object_handlers(), 
           sizeof(zend_object_handlers));
    
    ssd1306_object_handlers.offset = XtOffsetOf(ssd1306_object, std);
    ssd1306_object_handlers.free_obj = ssd1306_free_object;
    ssd1306_ce->create_object = ssd1306_create_object;

    return SUCCESS;
}

/* Module info */
PHP_MINFO_FUNCTION(ssd1306)
{
    php_info_print_table_start();
    php_info_print_table_header(2, "SSD1306 support", "enabled");
    php_info_print_table_row(2, "Version", PHP_SSD1306_VERSION);
    php_info_print_table_row(2, "SSD1306 Class", "available (extends AdafruitGFX)");
    php_info_print_table_end();
}

/* Module dependencies */
static const zend_module_dep ssd1306_deps[] = {
    ZEND_MOD_REQUIRED("adafruit_gfx")
    ZEND_MOD_END
};

/* Module entry */
zend_module_entry ssd1306_module_entry = {
    STANDARD_MODULE_HEADER_EX, NULL,
    ssd1306_deps,           /* Module dependencies */
    "ssd1306",              /* Extension name */
    NULL,                   /* No module-level functions */
    PHP_MINIT(ssd1306),     /* Module initialization */
    NULL,                   /* Module shutdown */
    NULL,                   /* Request initialization */
    NULL,                   /* Request shutdown */
    PHP_MINFO(ssd1306),     /* Module info */
    PHP_SSD1306_VERSION,    /* Version */
    STANDARD_MODULE_PROPERTIES
};

#if defined(ZTS) && defined(COMPILE_DL_SSD1306)
ZEND_TSRMLS_CACHE_DEFINE()
#endif

#ifdef COMPILE_DL_SSD1306
ZEND_GET_MODULE(ssd1306)
#endif
