<?php

namespace Core;

class App
{
    protected $router;

    public function __construct()
    {
        $this->router = new Router();
    }

    public function run()
    {
        // Initialize the routing process
        $this->router->dispatch();
    }
}