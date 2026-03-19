<?php namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\I18n\Time;

class Applications extends Frontcontroller
{
	use ResponseTrait;

	public function __construct() {
		parent::__construct();
	}

    public function index()
    {
        // $data['logged_user'] = $this->user;
		$data['settings'] = $this->settings;
		$data['current']['seo_title'] = 'Hotel Questionnaire';
		$data['current']['seo_description'] = 'Find the answers to your questions here and watch useful tutorials.';

        // session()->set("user", 1);
        // if(NULL === session("user_id")){
        //     return redirect()->to('/login');
        // }

        echo view('front/hotel_questionnaire/index_view', $data);
    }

    public function save()
    {
		$settings = $this->settings;
        $email_model = model('EmailModel');
        $ApplicationsModel = model('ApplicationsModel');
		$validation =  \Config\Services::validation();
		$rules = $ApplicationsModel->validationRules;
		$data = $this->request->getPost();

		$validation->reset();
		$validation->setRules($rules);
		if (!$validation->run($data)){
			// handle validation errors
			$response['message'] = implode('</br>', $validation->getErrors());
            $response['json'] = $validation->getErrors();
		}else{
			$response['message'] = 'Success';
			$files = $this->request->getFiles();
			$response['files'] = $files;

            // echo '<pre>';
            // print_r($files['files']);
            // die();

            // $date = str_replace( ':', '', $data['title']);
            if (!is_dir('uploads/applications/' . slugify($data['title']) . '-' .  slugify($data['phone']))) {
                mkdir('uploads/applications/' . slugify($data['title']) . '-' .  slugify($data['phone']), 0777, TRUE);
            }
            $files_urls = '';
            foreach($files['files'] as $key => $single_file){
                if($single_file->isValid()){
                    $file = $single_file;
                    // $response['ClientExtension'] = $file->getClientExtension();
                    // $response['guessExtension'] = $file->guessExtension();
                    // $response['getClientMimeType'] = $file->getClientMimeType();
                    // $response['getMimeType'] = $file->getMimeType();
                    // $name = $file->getRandomName();
                    $name = $file->getClientName();
                    $file->move(ROOTPATH . 'uploads/applications/' . slugify($data['title']) . '-' .  slugify($data['phone']));
                    $response['files'][$key] = 'uploads/applications/' . slugify($data['title']) . '-' .  slugify($data['phone']) . '/' . $name;
                    $files_urls .= ($key+1) . ". <a href=\"" . (base_url() . '/uploads/applications/' . slugify($data['title']) . '-' .  slugify($data['phone']) . '/' . $name) . "\">" . $name . "</a><br>";
                }
            }

            // echo '<pre>';
            // print_r($data);
            // die();
            // $ff = implode(',', $response['files']);
            $response['success'] = $ApplicationsModel->save($data);
			$response['inserted_id'] = $ApplicationsModel->getInsertID();

            // if($response['success'] AND $response['inserted_id'] != 0){
            //     $subject = 'New APPLICATION form submited';
            //     $data_template = [
            //         'title' => $data['title'],
            //         'phone' => $data['phone'],
            //         'email' => $data['email'],
            //         'message' => $data['message'],
            //         'files' => $files_urls
            //     ];
            //     $template = 'front/email_templates/new-application';
            //     $to = $settings['main_email'];
            //     $response['application_email_sent'] = $email_model->send_template($to, FALSE, $subject, $data_template, $template);
            // }

		}
		$response['data'] = $data;
		//echo json_encode($response);
		return $this->respond($response);
    }

}