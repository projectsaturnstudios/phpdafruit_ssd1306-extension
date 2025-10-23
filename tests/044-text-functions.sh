#!/bin/sh

export TEST_PHP_SRCDIR='/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c'
export CC='cc'
export TEST_PHP_EXECUTABLE='/usr/bin/php8.3'
export SHELL='/bin/bash'
export NO_INTERACTION='1'
export PWD='/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c'
export LOGNAME='angel'
export XDG_SESSION_TYPE='tty'
export MAKEOVERRIDES='${-*-command-variables-*-}'
export MOTD_SHOWN='pam'
export HOME='/home/angel'
export LANG='en_US.UTF-8'
export SSH_CONNECTION='deleted'
export MFLAGS=''
export XDG_SESSION_CLASS='user'
export MAKEFLAGS=' -- NO_INTERACTION=1'
export USER='angel'
export SHLVL='1'
export MAKELEVEL='1'
export XDG_SESSION_ID='21'
export XDG_RUNTIME_DIR='/run/user/1000'
export SSH_CLIENT='deleted'
export PATH='/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin:/usr/games:/usr/local/games:/snap/bin'
export DBUS_SESSION_BUS_ADDRESS='unix:path=/run/user/1000/bus'
export OLDPWD='/home/angel'
export _='/usr/bin/php8.3'
export SSH_AUTH_SOCK='deleted'
export SSH_TTY='deleted'
export TEMP='/tmp'
export TEST_PHP_EXECUTABLE_ESCAPED=''\''/usr/bin/php8.3'\'''
export TEST_PHP_CGI_EXECUTABLE=''
export TEST_PHP_CGI_EXECUTABLE_ESCAPED=''\'''\'''
export TEST_PHPDBG_EXECUTABLE=''
export TEST_PHPDBG_EXECUTABLE_ESCAPED=''\'''\'''
export REDIRECT_STATUS='1'
export QUERY_STRING=''
export PATH_TRANSLATED='/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/tests/044-text-functions.php'
export SCRIPT_FILENAME='/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/tests/044-text-functions.php'
export REQUEST_METHOD='GET'
export CONTENT_TYPE=''
export CONTENT_LENGTH=''
export TZ=''
export TEST_PHP_EXTRA_ARGS=' -n -c '\''/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/tmp-php.ini'\''  -d "output_handler=" -d "open_basedir=" -d "disable_functions=" -d "output_buffering=Off" -d "error_reporting=32767" -d "display_errors=1" -d "display_startup_errors=1" -d "log_errors=0" -d "html_errors=0" -d "track_errors=0" -d "report_memleaks=1" -d "report_zend_debug=0" -d "docref_root=" -d "docref_ext=.html" -d "error_prepend_string=" -d "error_append_string=" -d "auto_prepend_file=" -d "auto_append_file=" -d "ignore_repeated_errors=0" -d "precision=14" -d "serialize_precision=-1" -d "memory_limit=128M" -d "opcache.fast_shutdown=0" -d "opcache.file_update_protection=0" -d "opcache.revalidate_freq=0" -d "opcache.jit_hot_loop=1" -d "opcache.jit_hot_func=1" -d "opcache.jit_hot_return=1" -d "opcache.jit_hot_side_exit=1" -d "zend.assertions=1" -d "zend.exception_ignore_args=0" -d "zend.exception_string_param_max_len=15" -d "short_open_tag=0" -d "extension_dir=/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/modules/" -d "extension=adafruit_gfx.so" -d "extension=ssd1306.so" -d "session.auto_start=0" -d "zlib.output_compression=Off"'
export HTTP_COOKIE=''

case "$1" in
"gdb")
    gdb --args '/usr/bin/php8.3'  -n -c '/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/tmp-php.ini'   -d "output_handler=" -d "open_basedir=" -d "disable_functions=" -d "output_buffering=Off" -d "error_reporting=32767" -d "display_errors=1" -d "display_startup_errors=1" -d "log_errors=0" -d "html_errors=0" -d "track_errors=0" -d "report_memleaks=1" -d "report_zend_debug=0" -d "docref_root=" -d "docref_ext=.html" -d "error_prepend_string=" -d "error_append_string=" -d "auto_prepend_file=" -d "auto_append_file=" -d "ignore_repeated_errors=0" -d "precision=14" -d "serialize_precision=-1" -d "memory_limit=128M" -d "opcache.fast_shutdown=0" -d "opcache.file_update_protection=0" -d "opcache.revalidate_freq=0" -d "opcache.jit_hot_loop=1" -d "opcache.jit_hot_func=1" -d "opcache.jit_hot_return=1" -d "opcache.jit_hot_side_exit=1" -d "zend.assertions=1" -d "zend.exception_ignore_args=0" -d "zend.exception_string_param_max_len=15" -d "short_open_tag=0" -d "extension_dir=/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/modules/" -d "extension=adafruit_gfx.so" -d "extension=ssd1306.so" -d "session.auto_start=0" -d "zlib.output_compression=Off" -f "/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/tests/044-text-functions.php"  2>&1
    ;;
"lldb")
    lldb -- '/usr/bin/php8.3'  -n -c '/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/tmp-php.ini'   -d "output_handler=" -d "open_basedir=" -d "disable_functions=" -d "output_buffering=Off" -d "error_reporting=32767" -d "display_errors=1" -d "display_startup_errors=1" -d "log_errors=0" -d "html_errors=0" -d "track_errors=0" -d "report_memleaks=1" -d "report_zend_debug=0" -d "docref_root=" -d "docref_ext=.html" -d "error_prepend_string=" -d "error_append_string=" -d "auto_prepend_file=" -d "auto_append_file=" -d "ignore_repeated_errors=0" -d "precision=14" -d "serialize_precision=-1" -d "memory_limit=128M" -d "opcache.fast_shutdown=0" -d "opcache.file_update_protection=0" -d "opcache.revalidate_freq=0" -d "opcache.jit_hot_loop=1" -d "opcache.jit_hot_func=1" -d "opcache.jit_hot_return=1" -d "opcache.jit_hot_side_exit=1" -d "zend.assertions=1" -d "zend.exception_ignore_args=0" -d "zend.exception_string_param_max_len=15" -d "short_open_tag=0" -d "extension_dir=/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/modules/" -d "extension=adafruit_gfx.so" -d "extension=ssd1306.so" -d "session.auto_start=0" -d "zlib.output_compression=Off" -f "/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/tests/044-text-functions.php"  2>&1
    ;;
"valgrind")
    USE_ZEND_ALLOC=0 valgrind $2 '/usr/bin/php8.3'  -n -c '/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/tmp-php.ini'   -d "output_handler=" -d "open_basedir=" -d "disable_functions=" -d "output_buffering=Off" -d "error_reporting=32767" -d "display_errors=1" -d "display_startup_errors=1" -d "log_errors=0" -d "html_errors=0" -d "track_errors=0" -d "report_memleaks=1" -d "report_zend_debug=0" -d "docref_root=" -d "docref_ext=.html" -d "error_prepend_string=" -d "error_append_string=" -d "auto_prepend_file=" -d "auto_append_file=" -d "ignore_repeated_errors=0" -d "precision=14" -d "serialize_precision=-1" -d "memory_limit=128M" -d "opcache.fast_shutdown=0" -d "opcache.file_update_protection=0" -d "opcache.revalidate_freq=0" -d "opcache.jit_hot_loop=1" -d "opcache.jit_hot_func=1" -d "opcache.jit_hot_return=1" -d "opcache.jit_hot_side_exit=1" -d "zend.assertions=1" -d "zend.exception_ignore_args=0" -d "zend.exception_string_param_max_len=15" -d "short_open_tag=0" -d "extension_dir=/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/modules/" -d "extension=adafruit_gfx.so" -d "extension=ssd1306.so" -d "session.auto_start=0" -d "zlib.output_compression=Off" -f "/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/tests/044-text-functions.php"  2>&1
    ;;
"rr")
    rr record $2 '/usr/bin/php8.3'  -n -c '/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/tmp-php.ini'   -d "output_handler=" -d "open_basedir=" -d "disable_functions=" -d "output_buffering=Off" -d "error_reporting=32767" -d "display_errors=1" -d "display_startup_errors=1" -d "log_errors=0" -d "html_errors=0" -d "track_errors=0" -d "report_memleaks=1" -d "report_zend_debug=0" -d "docref_root=" -d "docref_ext=.html" -d "error_prepend_string=" -d "error_append_string=" -d "auto_prepend_file=" -d "auto_append_file=" -d "ignore_repeated_errors=0" -d "precision=14" -d "serialize_precision=-1" -d "memory_limit=128M" -d "opcache.fast_shutdown=0" -d "opcache.file_update_protection=0" -d "opcache.revalidate_freq=0" -d "opcache.jit_hot_loop=1" -d "opcache.jit_hot_func=1" -d "opcache.jit_hot_return=1" -d "opcache.jit_hot_side_exit=1" -d "zend.assertions=1" -d "zend.exception_ignore_args=0" -d "zend.exception_string_param_max_len=15" -d "short_open_tag=0" -d "extension_dir=/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/modules/" -d "extension=adafruit_gfx.so" -d "extension=ssd1306.so" -d "session.auto_start=0" -d "zlib.output_compression=Off" -f "/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/tests/044-text-functions.php"  2>&1
    ;;
*)
    '/usr/bin/php8.3'  -n -c '/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/tmp-php.ini'   -d "output_handler=" -d "open_basedir=" -d "disable_functions=" -d "output_buffering=Off" -d "error_reporting=32767" -d "display_errors=1" -d "display_startup_errors=1" -d "log_errors=0" -d "html_errors=0" -d "track_errors=0" -d "report_memleaks=1" -d "report_zend_debug=0" -d "docref_root=" -d "docref_ext=.html" -d "error_prepend_string=" -d "error_append_string=" -d "auto_prepend_file=" -d "auto_append_file=" -d "ignore_repeated_errors=0" -d "precision=14" -d "serialize_precision=-1" -d "memory_limit=128M" -d "opcache.fast_shutdown=0" -d "opcache.file_update_protection=0" -d "opcache.revalidate_freq=0" -d "opcache.jit_hot_loop=1" -d "opcache.jit_hot_func=1" -d "opcache.jit_hot_return=1" -d "opcache.jit_hot_side_exit=1" -d "zend.assertions=1" -d "zend.exception_ignore_args=0" -d "zend.exception_string_param_max_len=15" -d "short_open_tag=0" -d "extension_dir=/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/modules/" -d "extension=adafruit_gfx.so" -d "extension=ssd1306.so" -d "session.auto_start=0" -d "zlib.output_compression=Off" -f "/home/angel/Development/PHP/extensions/phpdafruit/php-ssd1306-i2c/tests/044-text-functions.php"  2>&1
    ;;
esac