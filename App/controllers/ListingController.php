<?php

namespace App\Controllers;

use Framework\Database;
use Framework\Validation;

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
     * @param array $params
     * @return void
     */
    public function details($params)
    {
        $id = $params['id'] ?? null;

        $params = [
            'id' => $id,
        ];

        $listing = $this->db->query("SELECT * FROM listings WHERE id = :id", $params)->fetch();

        if (!$listing) {
            // Handle the case where the listing is not found
            ErrorController::notFound();
            return;
        }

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

    /**
     * Store a new listing in the database
     * 
     * @return void
     */
    public function store()
    {

        $allowedFields = ['title', 'description', 'salary', 'tags', 'requirements', 'benefits', 'company', 'address', 'city', 'state', 'phone', 'email'];

        $new_listing_data = array_intersect_key($_POST, array_flip($allowedFields));

        $new_listing_data['user_id'] = 1;

        foreach ($new_listing_data as $key => $value) {
            $new_listing_data[$key] = sanitize($value);
        }

        $requiredFields = ['title', 'description', 'salary', 'company', 'city', 'state', 'email'];

        $errors = [];

        foreach ($requiredFields as $field) {
            //inspect($new_listing_data[$field]);
            if (empty($new_listing_data[$field]) || !Validation::string($new_listing_data[$field])) {
                $errors[$field] = ucfirst($field) . " is required.";
            }
        }

        if (!empty($errors)) {
            load_view('listings/create', [
                'errors' => $errors,
                'old' => $new_listing_data
            ]);
            return;
        } else {

            $fields = [];

            foreach ($new_listing_data as $field => $value) {

                $fields[] = $field;
            }

            $fields = implode(', ', $fields);

            $values = [];

            foreach ($new_listing_data as $field => $value) {

                if ($value === '') {

                    $new_listing_data[$field] = null;
                }

                $values[] = ':' . $field;
            }

            $values = implode(', ', $values);

            $sql = "INSERT INTO listings ({$fields}) VALUES ({$values});";
            //inspect($sql);
            $this->db->query($sql, $new_listing_data);

            //inspect($fields);
            //inspect($values);

            redirect('/listings');
        }
    }

    /**
     * Delete a listing
     * 
     * @param array $params
     * @return void
     */
    public function destroy($params)
    {

        $id = $params['id'];

        $params = [
            'id' => $id,
        ];

        $listing = $this->db->query('SELECT * FROM listings WHERE id = :id', $params)->fetch();

        if (!$listing) {

            ErrorController::notFound('Listing not found');
            return;
        }

        $this->db->query('DELETE FROM listings WHERE id = :id', $params);

        // Set flash message
        $_SESSION['success_message'] = 'Listing deleted successfully';

        redirect('/listings');
    }

    /**
     * Display edit form of a specific listing
     * 
     * @param array $params
     * @return void
     */
    public function edit($params)
    {
        $id = $params['id'] ?? null;

        $params = [
            'id' => $id,
        ];

        $listing = $this->db->query("SELECT * FROM listings WHERE id = :id", $params)->fetch();

        if (!$listing) {
            // Handle the case where the listing is not found
            ErrorController::notFound();
            return;
        }

        load_view('listings/edit', [

            'listing' => $listing,

        ]);
    }

    /**
     * Update a listing
     * 
     * @param array $params
     * @return void
     */
    public function update($params)
    {

        $id = $params['id'] ?? null;

        $params = [
            'id' => $id,
        ];

        $listing = $this->db->query("SELECT * FROM listings WHERE id = :id", $params)->fetch();

        if (!$listing) {
            // Handle the case where the listing is not found
            ErrorController::notFound();
            return;
        }

        $allowedFields = ['title', 'description', 'salary', 'tags', 'requirements', 'benefits', 'company', 'address', 'city', 'state', 'phone', 'email'];

        $updated_values = [];

        $updated_values = array_intersect_key($_POST, array_flip($allowedFields));

        $updated_values = array_map('sanitize', $updated_values);

        $required_fields = ['title', 'description', 'salary', 'email', 'city', 'state'];

        $errors = [];

        foreach ($required_fields as $field) {

            if (empty($updated_values[$field]) || !Validation::string($updated_values[$field])) {

                $errors[$field] = ucfirst($field) . ' is required';
            }
        }

        if (!empty($errors)) {

            load_view('listing/edit', [

                'listing' => $listing,
                'errors' => $errors,

            ]);
            exit;
        } else {

            // Submit to database
            $update_fields = [];

            foreach (array_keys($updated_values) as $field) {

                $update_fields[] = "{$field} = :{$field}";

            }
            
            $update_fields = implode(', ', $update_fields);
            
            $update_query = "UPDATE listings SET $update_fields WHERE id = :id;";

            $updated_values['id'] = $id;

            $this->db->query($update_query, $updated_values);

            $_SESSION['success_message'] = 'Listing updated';

            redirect('/listings/details/' . $id);

        }
    }
}
