<?php

namespace App\Controllers;

use Framework\Database;

class HomeController
{
    protected $db;

    /**
     * Constructor to initialize the database connection
     * 
     * @return void
     */
    public function __construct()
    {

        $config = require base_path('config/db.php');
        $this->db = new Database($config);
    }

    /**
     * Display the home page with a list of listings
     * 
     * @return void
     */
    public function index()
    {
        $listings = $this->db->query("SELECT * FROM listings LIMIT 6;")->fetchAll();

        load_view('home', [

            'listings' => $listings,

        ]);
    }
}
