<?php
require_once 'config.php';

/**
 * Database connection helper
 */
class DB {
    private static $login_pdo = null;
    private static $game_pdo = null;

    public static function getLogin() {
        if (MOCK_MODE) {
            return self::getMock();
        }

        if (self::$login_pdo === null) {
            try {
                $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_LOGIN . ";charset=utf8mb4";
                self::$login_pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } catch (PDOException $e) {
                // If DB is not available, fail gracefully in this demo environment
                return self::getMock();
            }
        }
        return self::$login_pdo;
    }

    public static function getGame() {
        if (MOCK_MODE) {
            return self::getMock();
        }

        if (self::$game_pdo === null) {
            try {
                $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_GAME . ";charset=utf8mb4";
                self::$game_pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } catch (PDOException $e) {
                // If DB is not available, fail gracefully
                return self::getMock();
            }
        }
        return self::$game_pdo;
    }

    private static function getMock() {
        return new class {
            public function prepare($sql) {
                return new class($sql) {
                    private $sql;
                    private $result = [];

                    public function __construct($sql) {
                        $this->sql = $sql;
                    }

                    public function execute($params = []) {
                        if (strpos($this->sql, 'SELECT COUNT(*)') !== false) {
                            $this->result = 42;
                            return true;
                        }
                        if (strpos($this->sql, 'SELECT name, email') !== false) {
                            $this->result = ['name' => 'MockUser', 'email' => 'mock@example.com', 'access_level' => 0, 'last_ip' => '127.0.0.1', 'last_login' => '2026-02-15 21:00:00'];
                            return true;
                        }
                        if (strpos($this->sql, 'SELECT name, exp') !== false || strpos($this->sql, 'SELECT name, level') !== false) {
                            $this->result = [
                                ['name' => 'HighOverlord', 'exp' => 1000000, 'level' => 65, 'race' => 'ELYOS', 'player_class' => 'GLADIATOR', 'online' => 1],
                                ['name' => 'SwiftShadow', 'exp' => 950000, 'level' => 64, 'race' => 'ASMODIANS', 'player_class' => 'ASSASSIN', 'online' => 0]
                            ];
                            return true;
                        }
                        return true;
                    }

                    public function fetch() {
                        return is_array($this->result) && isset($this->result[0]) ? $this->result[0] : $this->result;
                    }

                    public function fetchAll() {
                        return is_array($this->result) ? $this->result : [$this->result];
                    }

                    public function fetchColumn() {
                        return is_array($this->result) ? 0 : $this->result;
                    }
                };
            }

            public function query($sql) {
                $stmt = $this->prepare($sql);
                $stmt->execute();
                return $stmt;
            }
        };
    }
}

$ls_conn = DB::getLogin();
$gs_conn = DB::getGame();
?>
