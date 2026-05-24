<?php

class LogVisitMiddleware extends BaseMiddleware{
    public function apply(BaseController $controller, array $context) {
        $current_url=urldecode($_SERVER["REQUEST_URI"]);

        if (!isset($_SESSION['visited_urls'])) {
            $_SESSION['visited_urls'] = [];
        }
        
        $last_url = end($_SESSION['visited_urls']);
        if ($current_url != $last_url) {
            array_push($_SESSION['visited_urls'], $current_url);
        }
        
        if (count($_SESSION['visited_urls']) > 10) {
            array_shift($_SESSION['visited_urls']);
        }

        return $context;
    }
}