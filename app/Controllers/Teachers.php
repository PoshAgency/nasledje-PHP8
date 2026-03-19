<?php namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

class Teachers extends Frontcontroller
{
	use ResponseTrait;

	public function __construct() {
		parent::__construct();
		$this->model = model('TeachersModel');
        $controller = 'teachers';
	}

    public function index()
    {
		$data['logged_user'] = $this->user;
		$data['settings'] = $this->settings;

        $data['all_teachers'] = $this->model->all_teachers();

		$data['current']['image'] = base_url() . 'images/classes1.jpg';
		$data['current']['seo_title'] = 'Certified Lagree Teachers';
		$data['current']['seo_description'] = 'All teachers are certified by Lagree Fitness and their classes are powered by The Lagree Method.';
		echo view('front/teachers/index_view', $data);
    }

    public function slug($slug = '')
    {
		$data['logged_user'] = $this->user;
		$data['settings'] = $this->settings;
        $data['current'] = $this->model->current($slug);
		$data['current']['seo_title'] = $data['current']['firstname'] . ' ' . $data['current']['lastname'];
		$data['current']['seo_description'] = 'Digitalizovano Nasledje Teachers';
		$data['current']['seo_keywords'] = 'Digitalizovano Nasledje Teachers';
        $data['teacher_classes'] = $this->model->teacher_classes($data['current']['id']);

        // $data['total_duration'] = 0;
        // foreach($data['selected_classes_for_selection'] as $single){
        //     $data['total_duration'] = $data['total_duration'] + ((isset($single['duration']) AND $single['duration'] !='') ? $single['duration'] : 0);
        // }
        /*
		echo '<pre>';
		var_dump($data);
		die();
		*/
		return view('front/teachers/single_view', $data);
    }
}