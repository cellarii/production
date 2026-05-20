<?php

class LoginController extends TwigBaseController{
    public $template = "login.twig";
    public function post(array $context){
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $query = $this->pdo->prepare("SELECT password FROM user WHERE username = :username");
    $query->bindValue("username", $username);
    $query->execute();
    $user = $query->fetch();
    
    if ($user && $user['password'] === $password) {
        $_SESSION['is_logged'] = true;
        header("Location: /");
        exit;
    }
    
    $this->get($context);
    }

    public function get(array $context)
    {
        if (isset($_SESSION['is_logged']) && $_SESSION['is_logged'] === true) {
            header("Location: /");
            exit;
        }
        parent::get($context);
    }
}

































// class LoginController extends TwigBaseController {
//     public $template = "login.twig";
//     public $title = "Авторизация";
    
//     public function get(array $context)
//     {
//         if (isset($_SESSION['is_logged']) && $_SESSION['is_logged'] === true) {
//             header("Location: /");
//             exit;
//         }
//         parent::get($context);
//     }
    
//     public function post(array $context)
//     {
//         $username = trim($_POST['username'] ?? '');
//         $password = $_POST['password'] ?? '';
        
//         $query = $this->pdo->prepare("SELECT password FROM user WHERE username = :username");
//         $query->bindValue("username", $username);
//         $query->execute();
//         $user = $query->fetch();
        
//         if ($user && $user['password'] === $password) {
//             $_SESSION['is_logged'] = true;
//             header("Location: /");
//             exit;
//         } else {
//             header("Location: /login");
//             exit;
//         }
//     }
// }