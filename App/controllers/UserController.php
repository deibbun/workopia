<?php

namespace App\Controllers;

use Framework\Database;
use Framework\Validation;

class UserController
{

    protected $db;

    public function __construct()
    {

        $config = require base_path('config/db.php');
        $this->db = new Database($config);
    }

    /**
     * Show the login page
     * 
     * @return void
     */
    public function login()
    {

        load_view('users/login');
    }

    /**
     * Show the register page
     * 
     * @return void
     */
    public function create()
    {

        load_view('users/create');
    }

    /**
     * Insert user in db
     * 
     * @return void
     */
    public function store()
    {

        $name = $_POST['name'];
        $email = $_POST['email'];
        $city = $_POST['city'];
        $state = $_POST['state'];
        $password = $_POST['password'];
        $password_confirmation = $_POST['password_confirmation'];

        $errors = [];
        //$user = [];
        //$params = [];
        $min = 8;
        $max = 25;

        // Validate
        if (!Validation::email($email)) {

            $errors['email'] = 'Please enter a valid email';
        }
        if (!Validation::string($name, 2, 255)) {

            $errors['name'] = 'Please enter a valid name between 2 and 255 characters';
        }
        if (!Validation::string($city, 2, 45)) {

            $errors['city'] = 'Please enter a valid city between 2 and 45 characters';
        }
        if (!Validation::string($state, 2, 45)) {

            $errors['state'] = 'Please enter a valid state between 2 and 45 characters';
        }
        if (!Validation::password($password, $password_confirmation, $min, $max)) {

            $errors['password'] = 'Please enter a valid password between 8 and 25 characters';
        }

        if (!empty($errors)) {

            load_view('users/create', [

                'errors' => $errors,
                'user' => [
                    'name' => $name,
                    'email' => $email,
                    'city' => $city,
                    'state' => $state,
                    'password' => $password,
                ]

            ]);
            exit;
        }

        // Check for unique email
        $params = [
            'email' => $email,
        ];

        $existing_user = $this->db->query('SELECT * FROM users WHERE email = :email;', $params)->fetch();

        if ($existing_user) {

            $errors['email'] = 'That email already exists';
            load_view('users/create', [

                'errors' => $errors,
                'user' => [
                    'name' => $name,
                    'email' => $email,
                    'city' => $city,
                    'state' => $state,
                    'password' => $password,
                ]

            ]);
            exit;
        }

        // Create user account
        $params = [
            'name' => $name,
            'email' => $email,
            'city' => $city,
            'state' => $state,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];

        $this->db->query("INSERT INTO users (name, email, city, state, password) VALUES (:name, :email, :city, :state, :password);", $params)->fetch();
        
        redirect('/');
    }
}
