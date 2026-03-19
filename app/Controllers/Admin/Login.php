<?php namespace App\Controllers\Admin;

use App\Models\TeachersModel;
use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

class Login extends Admincontroller
{
	use ResponseTrait;

	public function __construct() {
		$this->model = new TeachersModel();
		$settingsModel = model('SettingsModel');
		$this->settings = $settingsModel->where(['id' => 1])->first();
	}

    public function index()
    {
		$data['settings'] = $this->settings;
        $uri = service('uri');
        $menu = $uri->getSegment(2);

        $data['return_url'] = '';
        if(isset($_GET['return_url'])){
            $data['return_url'] = $_GET['return_url'];
        }
        if($menu != 'login'){
            return redirect()->to('admin/login' . $data['return_url']);
        }

		echo view('admin/login/login_view', $data);
    }

    public function validate_login()
    {
		$request = service('request');

		$data = $request->getPost();
		$response = $this->model->login_user($data);
		if($response['success']){
			session()->set('admin', $response['user_id']);
		}
		$response['method'] = $request->getMethod();
		$response['request'] = $request;

		//echo json_encode($response);
		return $this->respond($response);
    }

    public function logout()
    {
		session()->remove('admin');
		$response['success'] = TRUE;
		return redirect('admin/login');
    }

    public function direct_login()
    {
		session()->set('admin', 1);
    }

    public function session()
    {
		if(session()->has('admin')){
			 echo session("admin");
			 echo "<br>";
		}
        echo "<pre>";
		print_r(session()->get());
        echo "</pre>";
    }
}