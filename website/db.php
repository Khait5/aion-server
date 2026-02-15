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
                die("Login Database connection failed: " . $e->getMessage());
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
                die("Game Database connection failed: " . $e->getMessage());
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
                        // Simple mock logic for login/register
                        if (strpos($this->sql, 'INSERT INTO account_data') !== false) {
                            return true;
                        }
                        if (strpos($this->sql, 'SELECT * FROM account_data') !== false) {
                            if (isset($params[':name']) && $params[':name'] === 'admin') {
                                $this->result = [
                                    'id' => 1,
                                    'name' => 'admin',
                                    'password' => hash_password('admin'),
                                    'access_level' => 0,
                                    'membership' => 0,
                                    'email' => 'admin@example.com',
                                    'last_ip' => '127.0.0.1'
                                ];
                            } else {
                                $this->result = false;
                            }
                            return true;
                        }
                        if (strpos($this->sql, 'SELECT count(*) FROM players WHERE online = 1') !== false) {
                            $this->result = ['count(*)' => 42];
                            return true;
                        }
                        if (strpos($this->sql, 'SELECT * FROM players') !== false) {
                            $this->result = [
                                ['name' => 'Gladiator', 'exp' => 1000000, 'race' => 'ELYOS', 'player_class' => 'GLADIATOR', 'ap' => 50000],
                                ['name' => 'Assassin', 'exp' => 2000000, 'race' => 'ASMODIANS', 'player_class' => 'ASSASSIN', 'ap' => 45000]
                            ];
                            return true;
                        }
                        return true;
                    }

                    public function fetch() {
                        return $this->result;
                    }

                    public function fetchAll() {
                        return is_array($this->result) && isset($this->result[0]) ? $this->result : [$this->result];
                    }

                    public function rowCount() {
                        return 1;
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
?>
