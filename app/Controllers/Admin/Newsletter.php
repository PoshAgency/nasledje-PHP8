<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\I18n\Time;

class Newsletter extends Admincontroller
{
	use ResponseTrait;

	public function __construct() {
		parent::__construct();
		$this->model = model('NewsletterModel');
	}

    public function index()
    {
		$data['settings'] = $this->settings;

        $data['sort_by'] = "Date Added";
        $data['all_newsletter'] = $this->model->findAll();
        $data['newsletter_count'] = $this->model->countAllResults();
        $data['page'] = 1;

        echo view('admin/newsletter/index_view', $data);
    }

    public function page($page = 1)
    {
        $post = $this->request->getPost();
		$data['settings'] = $this->settings;

        $data['sort_by'] = "Date Added";
        $data['all_newsletter'] = $this->model->all_newsletter(($page * session('per_page')) - session('per_page'), session('per_page'));
        $data['newsletter_count'] = $this->model->countAllResults();
        $data['page'] = $page;

        echo view('admin/newsletter/index_view', $data);
    }

    public function export_csv()
    {
        $list = $this->model->query("SELECT id, email from newsletter WHERE deleted_at IS NULL ORDER BY email asc")->getResultArray();
        $response['success'] = FALSE;

        $fileName = $_SERVER['DOCUMENT_ROOT'] . '/csv_newsletter.csv';

        if ( !file_exists($fileName) ) {
            // Open a file in write mode ('w')
            $fp = fopen($_SERVER['DOCUMENT_ROOT'] . '/csv_newsletter.csv', 'w');

            // Loop through file pointer and a line
            foreach ($list as $fields) {
                fputcsv($fp, $fields);
            }

            fclose($fp);
            $response['success'] = TRUE;
        }

		return $this->respond($response);
    }

    public function search()
    {
        $data = $this->request->getPost();
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
		$data['pending'] = $this->pending_classes;

        $data['all_newsletter'] = $this->model->all_newsletter(0, session('per_page'), $data['search_term']);
        $data['newsletter_count'] = $this->model->like('code', $data['search_term'])->countAllResults();
        $data['sort_by'] = "Date Added";
        $data['page'] = 1;

        echo view('admin/newsletter/index_view', $data);
    }

    public function sort_by($type = 'discount_newsletter.code', $direction = 'desc')
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
		$data['pending'] = $this->pending_classes;
        $data['all_newsletter'] = $this->model->all_newsletter(0, session('per_page'), NULL, ($type. " " . $direction));

        $data['classes_count'] = count($data['all_newsletter']);
        $types = array(
            "classes.created_atdesc" => "Date Added",
            "classes.codeasc" => "Ascending",
            "classes.codedesc" => "Descending",
            "countViewdesc" => "Popularity",
            "classRatedesc" => "Best Rated"
        );
        $data['sort_by'] = $types[$type.$direction];
        $data['page'] = 1;

        echo view('admin/newsletter/index_view', $data);
    }

    public function edit($edit_id = 0)
    {
        $data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
		$data['pending'] = $this->pending_classes;

        $data['current'] = $this->model->current($edit_id);

		/*
		echo '<pre>';
		var_dump($data);
		die();
		*/

		return view('admin/newsletter/edit_view', $data);
    }

    public function save()
    {
		$validation =  \Config\Services::validation();
		$rules = $this->model->validationRules;
		$data = $this->request->getPost();
		$validation->reset();
		$validation->setRules($rules);
		if (!$validation->run($data)){
			// handle validation errors
			//$prepared['validation_list'] = $validation->listErrors();
			//$response['message'] = implode('</br>', $this->model->errors());
			$response['message'] = implode('</br>', $validation->getErrors());
			$response['json'] = $validation->getErrors();
		}else{
			$response['message'] = 'Class successfully saved';

            if(isset($data['date_from']) AND Time::createFromFormat("m/d/Y" , $data['date_from'], 'America/Los_Angeles'))
            {
                $tmp = Time::createFromFormat("m/d/Y" , $data['date_from'], 'America/Los_Angeles');
                $data['date_from'] = $tmp->toDateString('Y-m-d');
            }
            if(isset($data['date_to']) AND Time::createFromFormat("m/d/Y" , $data['date_to'], 'America/Los_Angeles'))
            {
                $tmp = Time::createFromFormat("m/d/Y" , $data['date_to'], 'America/Los_Angeles');
                $data['date_to'] = $tmp->toDateString('Y-m-d');
            }

            if($data['id'] == 0){
                $response['success'] = $this->model->insert($data);
            }else{
                $response['success'] = $this->model->update($data['id'], $data);
            }

			$response['inserted_id'] = $data['id'] > 0 ? $data['id'] : $this->model->getInsertID();
		}
		$response['data'] = $data;
		//echo json_encode($response);
		return $this->respond($response);
    }
}