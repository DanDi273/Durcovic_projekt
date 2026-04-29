<?php

namespace App\Controllers;

use App\Models\User;

class AuthController
{
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);
            $errors = [];

            // Basic validation
            if (empty($username) || empty($password)) {
                $errors[] = 'Username and password are required.';
            }

            if (empty($errors)) {
                $userModel = new User();
                if ($userModel->register($username, $password)) {
                    $_SESSION['flash'] = 'Registration successful. You can now log in.';
                    header('Location: /auth/login');
                    exit;
                } else {
                    $errors[] = 'Registration failed. Username may already be taken.';
                }
            }

            // Load registration view with errors
            require_once '../views/auth/register.php';
        } else {
            require_once '../views/auth/register.php';
        }
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);
            $errors = [];

            // Basic validation
            if (empty($username) || empty($password)) {
                $errors[] = 'Username and password are required.';
            }

            if (empty($errors)) {
                $userModel = new User();
                $user = $userModel->authenticate($username, $password);

                if ($user) {
                    $_SESSION['user_id'] = $user->id;
                    header('Location: /tasks');
                    exit;
                } else {
                    $errors[] = 'Invalid username or password.';
                }
            }

            // Load login view with errors
            require_once '../views/auth/login.php';
        } else {
            require_once '../views/auth/login.php';
        }
    }

    public function logout()
    {
        session_start();
        session_destroy();
        header('Location: /auth/login');
        exit;
    }
}