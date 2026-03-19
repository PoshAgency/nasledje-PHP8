<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\I18n\Time;

class Menu extends Admincontroller
{
	use ResponseTrait;

	public function __construct() {
		parent::__construct();
		$this->model = model('MenuModel');
	}

    public function index()
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;

        $data['all_menu'] = $this->model->all_menus();

        echo view('admin/menu/index_view', $data);
    }

    public function edit($edit_id = 0)
    {
        $data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;

        $data['current'] = $this->model->current($edit_id);
        $data['menu'] = $this->model->categories_for_parent($data['current']['id'], NULL, "0,1,2");

		/*
		echo '<pre>';
		var_dump($data);
		die();
		*/

		return view('admin/menu/edit_view', $data);
    }

    public function save()
    {
		$MenuItemsModel = model('MenuItemsModel');
		$validation =  \Config\Services::validation();
		$rules = $MenuItemsModel->validationRules;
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
			$response['message'] = 'Menu item saved';

            $response['post'] = $data;
            // $response['success'] = $MenuItemsModel->save($data);
            if($data['id'] == 0){
                $response['success'] = $MenuItemsModel->insert($data);
            }else{
                $response['success'] = $MenuItemsModel->update($data['id'], $data);
            }

			$response['inserted_id'] = $data['id'] > 0 ? $data['id'] : $MenuItemsModel->getInsertID();
		}
		$response['data'] = $data;
		//echo json_encode($response);
		return $this->respond($response);
    }
}