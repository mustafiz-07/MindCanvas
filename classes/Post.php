<?php
require_once __DIR__ . '/../config/Database.php';

class Post {
    private $conn;
    private $table = 'posts';

    public $id;
    public $title;
    public $slug;
    public $content;
    public $excerpt;
    public $author_id;
    public $status;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (title, slug, content, excerpt, author_id, status, featured_image)
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssssiss",
            $data['title'],
            $data['slug'],
            $data['content'],
            $data['excerpt'],
            $data['author_id'],
            $data['status'],
            $data['featured_image']
        );

        return $stmt->execute();
    }
    
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET title = ?, slug = ?, content = ?, excerpt = ?, status = ?, featured_image = ?
                  WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssssssi",
            $data['title'],
            $data['slug'],
            $data['content'],
            $data['excerpt'],
            $data['status'],
            $data['featured_image'],
            $id
        );

        return $stmt->execute();
    }
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getAll($limit = 10, $offset = 0) {
        $query = "SELECT p.*, u.username as author_name 
                  FROM " . $this->table . " p
                  LEFT JOIN users u ON p.author_id = u.id
                  ORDER BY created_at DESC
                  LIMIT ? OFFSET ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function getPublished($limit = 10) {
        $query = "SELECT p.*, u.username as author_name 
                  FROM " . $this->table . " p
                  LEFT JOIN users u ON p.author_id = u.id
                  WHERE p.status = 'published'
                  ORDER BY created_at DESC
                  LIMIT ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function search($keyword) {
        $keyword = "%{$keyword}%";
        $query = "SELECT p.*, u.username as author_name 
                  FROM " . $this->table . " p
                  LEFT JOIN users u ON p.author_id = u.id
                  WHERE p.status = 'published'
                  AND (p.title LIKE ? OR p.content LIKE ?)
                  ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $keyword, $keyword);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function getById($id) {
        $query = "SELECT p.*, u.username as author_name 
                  FROM " . $this->table . " p
                  LEFT JOIN users u ON p.author_id = u.id
                  WHERE p.id = ?
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

}