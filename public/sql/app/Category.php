<?php
class Category {
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }
    public function all(): array {
        return $this->db->query('SELECT * FROM categories ORDER BY name')->fetchAll();
    }
}