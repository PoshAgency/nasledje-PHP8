<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

class Settings extends Admincontroller
{
	use ResponseTrait;

	public function __construct() {
		parent::__construct();
		$this->model = model('SettingsModel');
        $this->learn = TRUE;
	}

    public function index()
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/pages');
        }
        $data['current'] = $this->model->where("id", 1)->first();

        echo view('admin/settings/index_view', $data);
    }

    public function edit($edit_id = 0)
    {
        $data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/pages');
        }
        $data['current'] = $this->model->where("id", 1)->first();

		return view('admin/settings/index_view', $data);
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
			$response['message'] = 'Settings successfully saved';
			$files = $this->request->getFiles();
			$response['files'] = $files;
			if (isset($files['logo']) AND $files['logo']->isValid()){
				$file = $files['logo'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'uploads/settings', $name);
				$data['logo'] = 'uploads/settings/' . $name;
			}
			if (isset($files['popup_image']) AND $files['popup_image']->isValid()){
				$file = $files['popup_image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'uploads/settings', $name);
				$data['popup_image'] = 'uploads/settings/' . $name;
			}
            if (isset($files['cover_image']) AND $files['cover_image']->isValid()){
				$file = $files['cover_image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = 'spisak_zastupnika_' . $this->generate_slug() . '.' . $file->getClientExtension();
				$file->move(ROOTPATH . 'uploads/settings', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'uploads/pages/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'uploads/pages/' . $name, 98);
				$data['cover_image'] = 'uploads/settings/' . $name;
			}

            foreach($data as $key => $single_field){
                if(is_array($single_field)){
                    $data[$key] = json_encode($single_field);
                }
            }
            if(isset($data['popup_image_removed']) AND $data['popup_image_removed'] == 1){
                $data['popup_image'] = "";
            }
            unset($data['popup_image_removed']);

            if(isset($data['cover_image_removed']) AND $data['cover_image_removed'] == 1){
                $data['cover_image'] = "";
            }
            unset($data['cover_image_removed']);

            if($this->learn){
                add_fields('settings', $data);
            }

            if($data['id'] == 0){
                $response['success'] = $this->model->insert($data);
            }else{
                $response['success'] = $this->model->update($data['id'], $data);
            }
			$response['inserted_id'] = $data['id'] > 0 ? $data['id'] : $this->model->getInsertID();
		}

        $response['data'] = $data;
		return $this->respond($response);
    }
    function generate_slug($length = 8) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }
    
}