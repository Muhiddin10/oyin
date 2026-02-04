<?php
class Stats {
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }
    public function like(int $user_id, int $game_id): void {
        $this->db->prepare('INSERT IGNORE INTO game_likes (user_id,game_id) VALUES (?,?)')
                  ->execute([$user_id,$game_id]);
        $this->db->prepare('UPDATE games SET likes=(SELECT COUNT(*) FROM game_likes WHERE game_id=?) WHERE id=?')
                  ->execute([$game_id,$game_id]);
    }
    public function rate(int $user_id, int $game_id, int $rating): void {
        $this->db->prepare('REPLACE INTO game_ratings (user_id,game_id,rating) VALUES (?,?,?)')
                  ->execute([$user_id,$game_id,$rating]);
        $avg = $this->db->prepare('SELECT AVG(rating) FROM game_ratings WHERE game_id=?');
        $avg->execute([$game_id]);
        $this->db->prepare('UPDATE games SET rating=? WHERE id=?')
                  ->execute([$avg->fetchColumn(),$game_id]);
    }
}