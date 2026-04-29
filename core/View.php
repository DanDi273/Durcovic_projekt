<?php

class View
{
    protected $template;
    protected $data = [];

    public function __construct($template, $data = [])
    {
        $this->template = $template;
        $this->data = $data;
    }

    public function render()
    {
        // Extract data to variables
        extract($this->data);

        // Start output buffering
        ob_start();

        // Include the template file
        include $this->template;

        // Get the contents of the buffer
        $content = ob_get_clean();

        return $content;
    }
}