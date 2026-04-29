<?php

class Task {
    private $db;
    private $table = 'tasks';

    public $id;
    public $user_id;
    public $title;
    public $description;
    public $status;
    public $deadline;
    public $created_at;

    public function __construct($database) {
        $this->db = $database;
    }

    // Create a new task
    public function create() {
        $query = "INSERT INTO " . $this->table . " (user_id, title, description, status, deadline, created_at) 
                  VALUES (:user_id, :title, :description, :status, :deadline, NOW())";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':deadline', $this->deadline);

        return $stmt->execute();
    }

    // Read all tasks for a specific user
    public function readByUser() {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Update a task
    public function update() {
        $query = "UPDATE " . $this->table . " SET title = :title, description = :description, 
                  status = :status, deadline = :deadline WHERE id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':deadline', $this->deadline);

        return $stmt->execute();
    }

    // Delete a task
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $this->id);
        return $stmt->execute();
    }
}