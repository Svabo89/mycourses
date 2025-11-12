<?php
namespace App;

final class Config {
    private static $config = null;

    private static function load() {
        if (self::$config === null) {
            $configFile = __DIR__ . '/../config.ini';
            if (!file_exists($configFile)) {
                throw new \Exception("Configuration file not found");
            }
            self::$config = parse_ini_file($configFile, true);
        }
    }

    public static function get($key, $default = null) {
        self::load();

        $keys = explode('.', $key);
        $value = self::$config;

        foreach ($keys as $k) {
            if (!isset($value[$k])) {
                return $default;
            }
            $value = $value[$k];
        }

        return $value;
    }
}
