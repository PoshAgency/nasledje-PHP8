<?php namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

class HelpCenter extends Frontcontroller
{
	use ResponseTrait;

	public function __construct() {
		parent::__construct();
		$this->model = model('SubscribersModel');
    }
    public function index()
    {
		$data['logged_user'] = $this->user;
		$data['settings'] = $this->settings;

		$data['current']['seo_title'] = 'Help Center';
		$data['current']['seo_description'] = 'Find the answers to your questions here and watch useful tutorials.';

		echo view('helpcenter/index_view', $data);
    }
    public function account()
    {
		$data['logged_user'] = $this->user;
		$data['settings'] = $this->settings;

		$data['current']['seo_title'] = 'Help Center';
		$data['current']['seo_description'] = 'Find the answers to your questions here and watch useful tutorials.';
		echo view('helpcenter/account_view', $data);
    }
    public function subscription()
    {
		$data['logged_user'] = $this->user;
		$data['settings'] = $this->settings;

		$data['current']['seo_title'] = 'Help Center';
		$data['current']['seo_description'] = 'Find the answers to your questions here and watch useful tutorials.';
		echo view('helpcenter/subscription_view', $data);
    }
    public function watching()
    {
		$data['logged_user'] = $this->user;
		$data['settings'] = $this->settings;

		$data['current']['seo_title'] = 'Help Center';
		$data['current']['seo_description'] = 'Find the answers to your questions here and watch useful tutorials.';
		echo view('helpcenter/watching_view', $data);
    }

}