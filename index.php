<?php

date_default_timezone_set('Asia/Tokyo');
define('PRJ_DIR', dirname(__FILE__));
define('NOW_YMD', date('Y-m-d H:i:s'));

define('IS_DEBUG', true);

function config($key)
{
    static $config;
    if (is_null($config)) {
        $config = parse_ini_file('config.ini', true);
    }
    if (!array_key_exists($key, $config)) {
        throw new \Exception('key not exists.');
    }
    return $config[$key];
}

$requires = explode("\n", trim(file_get_contents('src/php/init_requirements.txt')));
foreach ($requires as $r) {
    require_once(trim($r));
}
[$featureFiles] = getFileLists('src/php');
foreach ($featureFiles as $featureFile) {
    $featureFile = str_replace('\\', '/', $featureFile);
    if (in_array($featureFile, $requires)) {
        continue;
    }
    if ($featureFile === 'src/php/init_requirements.txt') {
        continue;
    }
    require_once($featureFile);
}

main();
