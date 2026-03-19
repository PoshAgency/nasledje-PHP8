<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Models\PagesModel;
use App\Models\EmailModel;
use App\Models\SettingsModel;
use App\Models\SubscribersModel;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = ['front', 'text'];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;
    protected $email_model;
    protected $settings;
    protected $user;
    protected $footer_blog;
    protected $menu;
    protected $footer;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        // E.g.: $this->session = service('session');

		$model = new PagesModel();
		$this->email_model = new EmailModel();

		$settingsModel = new SettingsModel();
		$this->settings = $settingsModel->where(['id' => 1])->first();

		$subscribersModel = model('SubscribersModel');
		// $this->user = ['id' => 1];
        // if(NULL !== session("user_id")){
		$subscribersModel = model('SubscribersModel');
		$this->user = $subscribersModel->where(['id' => session("user_id")])->first();
        // }else{
        //     $this->user = NULL;
        // }
        $this->footer_blog = $model->query("SELECT * FROM blog WHERE deleted_at IS NULL AND status = 0 ORDER BY created_at desc LIMIT 0, 3")->getResultArray();

        $this->menu = $model->query("SELECT * FROM menu_items WHERE menu = 1 AND parent IS NULL ORDER BY sort")->getResultArray();
        foreach($this->menu as $key => $single){
            $this->menu[$key]['submenu'] = $model->query("SELECT * FROM menu_items WHERE menu = 1 AND parent = " . $single['id'] . " ORDER BY sort")->getResultArray();
        }

        $this->footer = $model->query("SELECT * FROM menu_items WHERE menu = 2 AND parent IS NULL ORDER BY sort")->getResultArray();
        foreach($this->footer as $key => $single){
            $this->footer[$key]['submenu'] = $model->query("SELECT * FROM menu_items WHERE menu = 2 AND parent = " . $single['id'] . " ORDER BY sort")->getResultArray();
        }
        helper('front');
        helper('admin');
    }

    public function search_airport()
	{
		$subscribersModel = model('SubscribersModel');
		$data = $this->request->getPost();
		$serachterm = $data['keyword'];

		$result['success'] = TRUE;
		$search_query = "";
		if ($serachterm <> '') {
			//$search_query = " HAVING t1.title LIKE '%first%' ";
			$search_query .= " HAVING t1.title LIKE '%" . $serachterm . "%' ";
		}

		$result['airports'] = $subscribersModel->query("SELECT id, ident, municipality, iata_code, name
                                                            FROM airports
                                                            WHERE ident LIKE '%" . $serachterm . "%'
                                                            OR municipality LIKE '%" . $serachterm . "%'
                                                            OR iata_code LIKE '%" . $serachterm . "%'
                                                            OR name LIKE '%" . $serachterm . "%'
                                                            ")->getResultArray();
		$result['html'] = view('admin/templates/ajax_airports_view', $result);
		// $result['post'] = $this->input->post();
		// echo '<pre>';
        // print_r($result['airports']);
		// echo '</pre>';
		// echo '<br>';
		// echo $serachterm;
		// echo '<br>';
        // echo $result['html'];
		return $this->respond($result);
	}

    public function sendMail() {

        $email = new \Config\Email();
        $request = service('request');
        $data = $request->getPost();

        $to = $data['mailTo'];
        $subject = $data['subject'];
        $message = $data['message'];

        $email = \Config\Services::email();

        $email->setTo($email->SMTPUser);
        $email->setFrom('info@kaxlifestyle.com', 'Confirm Registration');
        // $email->setBCC('kekacbreee@gmail.com');

        $email->setSubject($subject);
        $email->setMessage($message);

        if ($email->send()){
            echo 'Email successfully sent';
        }else{
            $data = $email->printDebugger(['headers']);
            print_r($data);
        }
    }

    public function get_id_from_slug($table, $slug = 0)
	{
        $currentModel = model($table . 'Model');
		$response = $currentModel->where(['slug' => $slug])->first();

        return $response['id'];
	}
    public function check_sess_numbers()
    {
        $response['broj1'] = session('broj1');
        $response['broj2'] = session('broj2');

		return $this->respond($response);
    }

    public function teacher_info($id = 0)
    {
        $TeachersModel = model('TeachersModel');
        if($id != 0){
            $response = $TeachersModel->query("SELECT * FROM teachers WHERE deleted_at IS NULL AND id = " . $id . "")->getFirstRow('array');
        }else{
            $response = NULL;
        }

        return $response;
    }

    public function upload()
	{
        $files = $this->request->getFiles();
        $file = $files['video'];

		if(!empty($file)){
        	$file_name   		=   $file->getName();
            $file_extension     =   $file->guessExtension();
            $allowed_extension  =   array('mp4', 'avi');

            if(in_array($file_extension,$allowed_extension)){
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'public/uploads/videos', $name);
				$data['uploaded_video'] = 'uploads/videos/' . $name;
                echo $data['uploaded_video'];

            }else{
            	echo 'Please upload valid file';
            }
        }
	}

    public function ajax_delete($table = NULL, $record_id = 0)
    {
		if($table != NULL){
            $currentModel = model($table . 'Model');
            if ($record_id > 0){
                $response['success'] = $currentModel->delete($record_id);
            }
        }else{
            $response = [];
        }
        return $this->respond($response);
    }

}
