<?php
class Game {
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }

    public function getBySlug(string $slug): ?array {
        $stmt = $this->db->prepare('SELECT * FROM games WHERE slug=?');
        $stmt->execute([$slug]);
        return $stmt->fetch() ?: null;
    }
    public function incrementViews(int $id): void {
        $this->db->prepare('UPDATE games SET views=views+1 WHERE id=?')->execute([$id]);
    }
    public function list(string $order = 'created_at DESC', int $limit = 10): array {
        return $this->db->query(
          "SELECT g.*,c.name category FROM games g JOIN categories c ON c.id=g.category_id ORDER BY $order LIMIT $limit"
        )->fetchAll();
    }
    public function listByCategory(int $cat_id): array {
        $stmt = $this->db->prepare(
          'SELECT g.*,c.name category FROM games g JOIN categories c ON c.id=g.category_id WHERE g.category_id=? ORDER BY title'
        );
        $stmt->execute([$cat_id]);
        return $stmt->fetchAll();
    }
    public function save(array $data, ?int $id = null): void {
        if ($id) {
            $sql = 'UPDATE games SET category_id=?, title=?, slug=?, description=?, thumbnail=?, game_path=? WHERE id=?';
            $params = [$data['category_id'],$data['title'],$data['slug'],$data['description'],$data['thumbnail'],$data['game_path'],$id];
        } else {
            $sql = 'INSERT INTO games (category_id,title,slug,description,thumbnail,game_path) VALUES (?,?,?,?,?,?)';
            $params = [$data['category_id'],$data['title'],$data['slug'],$data['description'],$data['thumbnail'],$data['game_path']];
        }
        $this->db->prepare($sql)->execute($params);
    }
    public function delete(int $id): void {
        $this->db->prepare('DELETE FROM games WHERE id=?')->execute([$id]);
    }
}