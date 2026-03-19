<?php namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

class Emails extends Frontcontroller
{
    protected $model;
	use ResponseTrait;

	public function __construct() {
		parent::__construct();
	}

    public function index()
    {
		echo view('front/email_templates/contact-form');
    }
}