<?php

class LooginRequiredMiddleware extends BaseMiddleware{
    public function apply(BaseController $controller, array $context) {   
    session_set_cookie_params(10*60*60);
    session_start();     
    $is_logged = isset($_SESSION['is_logged']) ? $_SESSION['is_logged'] : false;
    
    if (!$is_logged) {
        header("Location: /login");
        exit;
    }
}
}