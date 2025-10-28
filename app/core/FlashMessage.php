<?php

namespace App\Core;

class FlashMessage {
    const SESSION_KEY = 'flash_messages';
    
    /**
     * Add a flash message
     *
     * @param string $type Message type (e.g., 'success', 'error', 'info', 'warning')
     * @param string $message The message to display
     * @return void
     */
    public static function add(string $type, string $message): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = [];
        }
        
        $_SESSION[self::SESSION_KEY][] = [
            'type' => $type,
            'message' => $message,
            'timestamp' => time()
        ];
    }
    
    /**
     * Get all flash messages
     *
     * @param bool $clear Clear messages after retrieval
     * @return array
     */
    public static function getMessages(bool $clear = true): array {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $messages = $_SESSION[self::SESSION_KEY] ?? [];
        
        if ($clear) {
            self::clear();
        }
        
        return $messages;
    }
    
    /**
     * Check if there are any flash messages
     *
     * @return bool
     */
    public static function hasMessages(): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        return !empty($_SESSION[self::SESSION_KEY] ?? []);
    }
    
    /**
     * Clear all flash messages
     *
     * @return void
     */
    public static function clear(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        unset($_SESSION[self::SESSION_KEY]);
    }
    
    /**
     * Render all flash messages as HTML
     *
     * @return string HTML output
     */
    public static function render(): string {
        $messages = self::getMessages();
        $output = '';
        
        foreach ($messages as $message) {
            $output .= sprintf(
                '<div class="alert alert-%s alert-dismissible fade show" role="alert">%s' .
                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' .
                '</div>',
                htmlspecialchars($message['type']),
                htmlspecialchars($message['message'])
            );
        }
        
        return $output;
    }
}
