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

}