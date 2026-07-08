<?php

echo "PHP Version: " . phpversion() . "<br><br>";

echo "Loaded php.ini: " . php_ini_loaded_file() . "<br><br>";

echo "System Temp: " . sys_get_temp_dir() . "<br><br>";

phpinfo();