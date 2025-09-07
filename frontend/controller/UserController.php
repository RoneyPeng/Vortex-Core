<?php
    class UserController {
        private $userModel;
        public function __construct(){
            require_once('model/UserModel.php');
            $this->userModel = new UserModel();
        }

        public function renderRegister() {
            require_once('views/register.php');
        }

        public function renderLogin() {
            require_once('views/login.php');
        }
    }