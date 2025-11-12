<?php
namespace App\Controllers;

use App\Views\View;

class HomeController extends BaseController {
    public function index() {
        $user = $this->getCurrentUser();

        View::render('pages/hub', [
            'title' => 'EventSync Hub - RIT Event Management',
            'user' => $user
        ]);
    }
}
