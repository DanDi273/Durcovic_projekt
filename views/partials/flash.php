<?php
session_start();

// Check if there are any flash messages to display
if (isset($_SESSION['flash_message'])) {
    echo '<div class="flash-message">' . htmlspecialchars($_SESSION['flash_message']) . '</div>';
    // Clear the flash message after displaying it
    unset($_SESSION['flash_message']);
}
?>