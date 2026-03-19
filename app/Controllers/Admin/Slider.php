<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\I18n\Time;

class Slider extends Admincontroller
{
	use ResponseTrait;

	public function __construct() {
		parent::__construct();
		$this->model = model('SliderModel');
	}

    public function index()
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/classes');
        }

        $data['all_sliders'] = $this->model->query("SELECT * FROM slider WHERE deleted_at IS NULL AND status = 0 ORDER BY sort")->getResultArray();
        $data['draft_sliders'] = $this->model->query("SELECT * FROM slider WHERE deleted_at IS NULL AND status = 1")->getResultArray();

        $data['sliders_count'] = $this->model->countAllResults();
        $data['sort_by'] = "Date Joined";
        $data['page'] = 1;

        echo view('admin/slider/index_view', $data);
    }

    public function deleted($edit_id = 0)
    {
		$usertypes = model('UsertypesModel');
        $data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/classes');
        }

        $current = $this->model->query("SELECT * FROM slider WHERE deleted_at IS NULL AND status = 1 AND id = " . $edit_id)->getResultArray();
		$data['current'] = $current[0];

        echo view('admin/slider/deleted_view', $data);
    }
    public function sort_table()
    {
        $data = $this->request->getPost();
        $data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/classes');
        }

		$sorting = $data['sorting'];
		if (count($sorting) > 0) {
			foreach ($sorting as $key => $single) {
				$this->model->save($single);
			}
		}
		$result['success'] = TRUE;

		return $this->respond($result);
    }

    public function edit($edit_id = 0)
    {
		$usertypes = model('UsertypesModel');
        $data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/classes');
        }

		$data['current'] = $this->model->where(['id' => $edit_id])->first();

		return view('admin/slider/edit_view', $data);
    }
    public function save()
    {
		$validation =  \Config\Services::validation();
		$rules = $this->model->validationRules;
		$data = $this->request->getPost();

        $response['rules'] = $rules;
		$validation->reset();
		$validation->setRules($rules);
		if (!$validation->run($data)){
			// handle validation errors
			//$prepared['validation_list'] = $validation->listErrors();
			//$response['message'] = implode('</br>', $this->model->errors());
			$response['message'] = implode('</br>', $validation->getErrors());
			$response['json'] = $validation->getErrors();
		}else{
			$response['message'] = 'Slide successfully saved';
			$files = $this->request->getFiles();
			$response['files'] = $files;
			if (isset($files['cover_image']) AND $files['cover_image']->isValid()){
				$file = $files['cover_image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'public/uploads/slider', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'public/uploads/slider/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'public/uploads/slider/' . $name, 98);
				$data['cover_image'] = 'uploads/slider/' . $name;
			}
			if (isset($files['mob_cover_image']) AND $files['mob_cover_image']->isValid()){
				$file = $files['mob_cover_image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'public/uploads/slider', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'public/uploads/slider/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'public/uploads/slider/' . $name, 98);
				$data['mob_cover_image'] = 'uploads/slider/' . $name;
			}

            if($data['cover_image_removed'] == 1){
                $data['cover_image'] = "";
            }
            unset($data['cover_image_removed']);

            if($data['mob_cover_image_removed'] == 1){
                $data['mob_cover_image'] = "";
            }
            unset($data['mob_cover_image_removed']);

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