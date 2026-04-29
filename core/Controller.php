<?php

namespace Core;

class Controller
{
    protected function view($view, $data = [])
    {
        // Extract data to variables for use in the view
        extract($data);
        
        // Include the view file
        require_once "../views/{$view}.php";
    }

    protected function redirect($url)
    {
        header("Location: $url");
        exit;
    }
}