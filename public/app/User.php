<?php
class User {
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }
    public function register(string $user, string $pass): bool {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        try {
            $this->db->prepare('INSERT INTO users (username,password) VALUES (?,?)')
                     ->execute([$user,$hash]);
            return true;
        } catch (PDOException $e) { return false; }
    }
    public function login(string $user, string $pass): ?int {
        $stmt = $this->db->prepare('SELECT id,password FROM users WHERE username=?');
        $stmt->execute([$user]);
        $row = $stmt->fetch();
        if ($row && password_verify($pass, $row['password'])) {
            return (int)$row['id'];
        }
        return null;
    }
}