<?php

namespace Controllers;

use Models\Task;
use Models\User;

class TaskController extends Controller
{
    protected $taskModel;

    public function __construct()
    {
        $this->taskModel = new Task();
    }

    public function index()
    {
        // Get the logged-in user's tasks
        $userId = $_SESSION['user_id'];
        $tasks = $this->taskModel->getTasksByUserId($userId);
        $this->view('tasks/index', ['tasks' => $tasks]);
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'];
            $description = $_POST['description'];
            $deadline = $_POST['deadline'];
            $status = $_POST['status'];

            // Validate input
            if ($this->validateTaskInput($title, $description, $deadline)) {
                $userId = $_SESSION['user_id'];
                $this->taskModel->createTask($userId, $title, $description, $status, $deadline);
                $_SESSION['flash_message'] = 'Task created successfully!';
                header('Location: /tasks');
                exit;
            }
        }
        $this->view('tasks/create');
    }

    public function edit($id)
    {
        $task = $this->taskModel->getTaskById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'];
            $description = $_POST['description'];
            $deadline = $_POST['deadline'];
            $status = $_POST['status'];

            // Validate input
            if ($this->validateTaskInput($title, $description, $deadline)) {
                $this->taskModel->updateTask($id, $title, $description, $status, $deadline);
                $_SESSION['flash_message'] = 'Task updated successfully!';
                header('Location: /tasks');
                exit;
            }
        }

        $this->view('tasks/edit', ['task' => $task]);
    }

    public function delete($id)
    {
        $this->taskModel->deleteTask($id);
        $_SESSION['flash_message'] = 'Task deleted successfully!';
        header('Location: /tasks');
        exit;
    }

    private function validateTaskInput($title, $description, $deadline)
    {
        // Basic validation for task input
        return !empty($title) && !empty($description) && !empty($deadline);
    }
}