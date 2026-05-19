<?php

namespace App\Controllers;

use Framework\Database;
use Framework\Validation;

class ListingController
    
{
    protected $db;

    public function __construct()
    {
        
        $config = require basePath('config/db.php');

    $this->db = new Database($config);

    }

    public function index() 
    {


    $listings = $this->db->query('SELECT * FROM listings')->fetchALL();
        loadView('listings/index', 
        [
            'listings' => $listings
            ]);
    }
    public function create() 
    {
        loadView('listings/create');
    }

    public function show($params) 
    {
        $id = $params['id'] ?? '';
        $params = [
            'id' => $id
        ];
        $listing = $this->db->query('SELECT * FROM listings WHERE id = :id', $params)->fetch();

        if (!$listing) {
            ErrorController::notFound('Listing not found');
            return;
        }

        loadView('listings/show', [
            'listing' => $listing
        ]);
    }
    public function store(){
       $allowedFields = [
        'title', 'description','salary', 'tags', 'company', 'address', 'city', 'state', 'phone', 'email', 'requierments', 'benefits'
       ];

        $newListingData = array_intersect_key($_POST, array_flip($allowedFields));


        $newListingData ['user_id'] = 1;

        $newListingData = array_map('sanitize', '$newListingData');

        $requiredFields = ['title', 'description', 'email', 'city', 'state'];

        $errors = [];

        foreach (requiredFields as $field){
            if(empty(newListingData[$field]) || !Validation::string((newListingData[$field]))){
                $errors[$field] = ucfirst ($field) . ' is required';
            }
        }
        if (!empty($errors)){
            loadView ('listings/create', ['errors' => $errors,
            'listings' => $newListingData]);
        }else {
            /*echo "Success";*/
            /*$this->db->query('INSERT INTO listings(title, description, salary, tags, company, address, city, state, phone, email, reuirements, benefits, user_id) VALUES (:title, :description, :salary, :tags, :company, :address, :city, :state, :phone, :email, :requirements, :benefits, :user_id)', $newListingData);*/

            $fields =[];

            foreach($newListingData as $field => $value){
                $fields[] = $fields;
            }
            $fields = implode(', ', $fields);

            inspectAndDie($fields);
        }
    }
    public function search()
    {
        $keywords = $_GET['keywords'] ?? '';

        $params = [
            'keywords' => "%{$keywords}%"
        ];

        $listings = $this->db->query(
            'SELECT * FROM listings 
            WHERE title LIKE :keywords 
            OR description LIKE :keywords',
            $params
        )->fetchAll();

        loadView('listings/index', [
            'listings' => $listings
        ]);
    }
}
