<?php
/**
 * JD ACES SDK 入口文件
 * 
 * 使用方法:
 * require_once __DIR__ . '/vendor/autoload.php';
 * 
 * 或者使用 Composer 自动加载:
 * use JdSdk\JdClient;
 * use ACES\TDEClient;
 */

// 定义默认常量（可在引入此文件前覆盖）
if (!defined("JD_SDK_WORK_DIR")) {
    define("JD_SDK_WORK_DIR", sys_get_temp_dir() . DIRECTORY_SEPARATOR . "jd_sdk" . DIRECTORY_SEPARATOR);
}

if (!defined("JD_SDK_DEV_MODE")) {
    define("JD_SDK_DEV_MODE", true);
}

// 确保工作目录存在
if (!is_dir(JD_SDK_WORK_DIR)) {
    mkdir(JD_SDK_WORK_DIR, 0755, true);
}

// 日志文件路径
if (!defined("LOGCONSOLE")) {
    define("LOGCONSOLE", JD_SDK_WORK_DIR . "tde.log");
}

if (!defined("LOGLEVEL")) {
    define("LOGLEVEL", \Monolog\Logger::INFO);
}
