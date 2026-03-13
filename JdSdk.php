<?php
/**
 * JD ACES PHP SDK
 * 
 * 京东 ACES 数据加密 SDK - 标准 Composer 包版本
 * 
 * @package JdSdk
 * @author kylin87
 * @version 1.0.0
 */

// 自动加载常量定义
if (!defined("JD_SDK_WORK_DIR")) {
    define("JD_SDK_WORK_DIR", sys_get_temp_dir() . DIRECTORY_SEPARATOR . "jd_sdk" . DIRECTORY_SEPARATOR);
}

if (!defined("JD_SDK_DEV_MODE")) {
    define("JD_SDK_DEV_MODE", true);
}

if (!defined("LOGCONSOLE")) {
    define("LOGCONSOLE", JD_SDK_WORK_DIR . "tde.log");
}

if (!defined("LOGLEVEL")) {
    define("LOGLEVEL", \Monolog\Logger::INFO);
}

// 确保工作目录存在
if (!is_dir(JD_SDK_WORK_DIR)) {
    mkdir(JD_SDK_WORK_DIR, 0755, true);
}
