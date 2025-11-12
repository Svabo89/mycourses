<?php
namespace App\Views;

class View {
    public static function render($template, $data = []) {
        extract($data);
        include VIEW_PATH . '/inc/header.php';
        include VIEW_PATH . '/' . $template . '.php';
        include VIEW_PATH . '/inc/footer.php';
    }
}
