<?php

namespace App\Controllers;

use Framework\Database;

class ListingController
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
     * Display a list of all listings
     * 
     * @return void
     */
    public function index()
    {

        $listings = $this->db->query("SELECT * FROM listings ORDER BY created_at DESC")->fetchAll();

        load_view('listings/index', [
            'listings' => $listings,
        ]);
    }

    /**
     * Display details of a specific listing
     * 
     * @return void
     */
    public function details()
    {
        $id = $_GET['id'] ?? null;

        $params = [
            'id' => $id,
        ];

        $listing = $this->db->query("SELECT * FROM listings WHERE id = :id", $params)->fetch();

        load_view('listings/details', [

            'listing' => $listing,

        ]);
    }

    /**
     * Display the form to create a new listing
     * 
     * @return void
     */
    public function create()
    {
        load_view('listings/create');
    }
}
