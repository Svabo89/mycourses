<?php
namespace App\Models;

use PDO;
use PDOException;

class Model {
    protected PDO $db;

    public function __construct() {
        try {
            $baseDir = dirname(__DIR__, 2);
            $configPath = $baseDir . '/config.ini';

            if (file_exists($baseDir . '/config-solace.ini')) {
                $configPath = $baseDir . '/config-solace.ini';
            } else if (file_exists($baseDir . '/config-local.ini')) {
                $configPath = $baseDir . '/config-local.ini';
            }

            if (!file_exists($configPath)) {
                throw new \Exception("Configuration file not found at: $configPath");
            }

            $config = parse_ini_file($configPath, true);

            if (!isset($config['db'])) {
                throw new \Exception("Database configuration section not found in config.ini");
            }

            $cfg = $config['db'];

            $this->db = new PDO(
                $cfg['dsn'],
                $cfg['username'],
                $cfg['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            error_log("Database connection error: " . $e->getMessage());
            throw new \Exception("Database connection failed. Please check your configuration.");
        }
    }

    protected function getConnection(): PDO {
        return $this->db;
    }
}
