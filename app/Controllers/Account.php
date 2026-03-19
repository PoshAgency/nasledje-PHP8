<?php namespace App\Controllers;

require_once 'dompdf/autoload.inc.php';
use App\Models\InitiativesModel;
use App\Models\KonkursiIzvestajiModel;
use App\Models\KonkursiIzvestajiSubmitedModel;
use App\Models\KonkursiModel;
use Dompdf\Dompdf;
use Dompdf\Options;

use CodeIgniter\Controller;
use App\Models\StripeModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

class Account extends Frontcontroller
{
	use ResponseTrait;

	public function __construct() {
		$this->model = model('SubscribersModel');
	}

    public function index()
    {
        $KonkursiModel = new KonkursiModel();
        $InitiativesModel = new InitiativesModel();
        $KonkursiIzvestajiSubmitedModel = new KonkursiIzvestajiSubmitedModel();
        $data['logged_user'] = $this->user;
		// $teacherModel = model('TeachersModel');
		$data['settings'] = $this->settings;
        if(!isset($data['logged_user'])){
            return redirect()->to('/');
        }
		$data['current'] = $this->model->where(['id' => $data['logged_user']['id']])->first();
        $otvoreni_konkursi = $KonkursiModel->all_konkursi_active();
        $data['otvoreni_konkursi'] = count($otvoreni_konkursi);
        $data['my_konkursi_active'] = $KonkursiModel->my_konkursi_active();
        $data['moji_konkursi'] = count($data['my_konkursi_active']);
        $data['predati_izvestaji'] = $KonkursiIzvestajiSubmitedModel->query("SELECT created_at FROM konkursi_izvestaji_submited WHERE user_id = " . session('user_id') . " ORDER BY created_at DESC LIMIT 1")->getRowArray();
        $data['moje_inicijative'] = $InitiativesModel->query("SELECT COUNT(*) AS total FROM initiatives WHERE user_id = " . session('user_id') . "")->getRowArray();        

        // $data['current']['teacher_profile'] = $this->teacher_info(session('teacher'));

		$data['current']['seo_title'] = 'Classes | Nasleđe';
		$data['current']['seo_description'] = 'Nasleđe Classes';
		$data['current']['seo_keywords'] = 'Nasleđe Classes';

		echo view('account/dashboard/index_view', $data);
    }

    public function profile()
    {
        $data['logged_user'] = $this->user;
		// $teacherModel = model('TeachersModel');
		$data['settings'] = $this->settings;
        if(!isset($data['logged_user'])){
            return redirect()->to('/');
        }
		$data['current'] = $this->model->where(['id' => $data['logged_user']['id']])->first();

		$data['current']['seo_title'] = 'Classes | Nasleđe';
		$data['current']['seo_description'] = 'Nasleđe Classes';
		$data['current']['seo_keywords'] = 'Nasleđe Classes';

		echo view('account/index_view', $data);
    }

    public function konkursi()
    {
        $KonkursiModel = new KonkursiModel();
        $data['logged_user'] = $this->user;
		// $teacherModel = model('TeachersModel');
		$data['settings'] = $this->settings;
        if(!isset($data['logged_user'])){
            return redirect()->to('/');
        }
		$data['all_konkursi'] = $KonkursiModel->all_konkursi_active();

		$data['current']['seo_title'] = 'Classes | Nasleđe';
		$data['current']['seo_description'] = 'Nasleđe Classes';
		$data['current']['seo_keywords'] = 'Nasleđe Classes';

		echo view('account/konkursi_view', $data);
    }

    public function izvestaji_rokovi()
    {
        $KonkursiModel = new KonkursiModel();
        $data['logged_user'] = $this->user;
		// $teacherModel = model('TeachersModel');
		$data['settings'] = $this->settings;
        if(!isset($data['logged_user'])){
            return redirect()->to('/');
        }
		$data['my_konkursi_active'] = $KonkursiModel->my_konkursi_active();

		$data['current']['seo_title'] = 'Classes | Nasleđe';
		$data['current']['seo_description'] = 'Nasleđe Classes';
		$data['current']['seo_keywords'] = 'Nasleđe Classes';

		echo view('account/konkursi-rokovi-izvestaji_view', $data);
    }

    public function konkurs_pregled($id)
    {
        $KonkursiModel = new KonkursiModel();
        $KonkursiIzvestajiModel = new KonkursiIzvestajiModel();
        $data['logged_user'] = $this->user;
		// $teacherModel = model('TeachersModel');
		$data['settings'] = $this->settings;
        if(!isset($data['logged_user'])){
            return redirect()->to('/');
        }
		$data['current'] = $KonkursiModel->current($id);
        $data['documents']  = $KonkursiModel->query('SELECT url FROM konkursi_documents WHERE konkurs_id = ' . $id)->getResultArray();
        $data['reports_assigned'] = $KonkursiIzvestajiModel->where(['konkurs_id' => $id])->findAll();

		echo view('account/konkurs-single_view', $data);
    }

    public function konkursi_istorija()
    {
        $KonkursiModel = new KonkursiModel();
        $data['logged_user'] = $this->user;
		// $teacherModel = model('TeachersModel');
		$data['settings'] = $this->settings;
        if(!isset($data['logged_user'])){
            return redirect()->to('/');
        }
		$data['all_konkursi'] = $KonkursiModel->my_konkursi_active();
		$data['all_konkursi_closed'] = $KonkursiModel->my_konkursi_closed();

		$data['current']['seo_title'] = 'Konkursi istorija | Nasleđe';
		$data['current']['seo_description'] = 'Nasleđe Konkursi istorija';
		$data['current']['seo_keywords'] = 'Nasleđe Konkursi istorija';

		echo view('account/konkursi-istorija_view', $data);
    }

     public function save_notifications()
    {
		$request = service('request');
		$data = $this->request->getPost();
		$response['data'] = $data;
		$data['id'] = $this->user['id'];
        $data[$data['field_name']] = $data['field_val'];

        if($data['id'] == 0){
            $response['success'] = $this->model->insert($data);
        }else{
            $response['success'] = $this->model->update($data['id'], $data);
        }

		return $this->respond($response);
    }

     public function send_report()
    {
        $KonkursiIzvestajiSubmitedModel = new KonkursiIzvestajiSubmitedModel();
		$data = $this->request->getPost();
		$response['data'] = $data;
        $files = $this->request->getFiles();
        $response['files'] = $files;
        $path = ROOTPATH . 'public/uploads/izvestaji';
        $path2 = ROOTPATH . 'public/uploads/izvestaji/' . $data['user_id'];
        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }
        if (!file_exists($path2)) {
            mkdir($path2, 0777, true);
        }

        if (isset($files['url']) AND $files['url']->isValid()){
            $file = $files['url'];
            $response['ClientExtension'] = $file->getClientExtension();
            if($response['ClientExtension'] != 'zip' AND $response['ClientExtension'] != 'doc' AND $response['ClientExtension'] != 'docx' AND $response['ClientExtension'] != 'pdf'){
                return $this->respond(['success' => FALSE, 'extension' => $response['ClientExtension'], 'message' => 'Projektna dokumentacija mora biti u zip, doc, docx ili pdf formatu!']);
            }
            $name = 'Izvestaj_' . $data['konkurs_id'] . '_' . $data['user_id'] . '.' . $file->getClientExtension();
            $response['file'] = $file->move(ROOTPATH . 'public/uploads/izvestaji/' . $data['user_id'], $name);
            $data['url'] = 'uploads/izvestaji/' . $data['user_id'] . '/' . $name;
        // }else{
        //     return $files['application_doc']->getErrorString();
        }


        $response['success'] = $KonkursiIzvestajiSubmitedModel->insert($data);
        $response['errors'] = $KonkursiIzvestajiSubmitedModel->errors();

		return $this->respond($response);
    }

    public function save_profile()
    {
        $TeachersModel = model('TeachersModel');
		$validation =  \Config\Services::validation();
		$rules = $this->model->validationRules;
		$data = $this->request->getPost();
        $data['user_data'] = $data['user'];
        if(isset($data['teacher'])){
            $data['teacher_data'] = $data['teacher'];
        }else{
            $data['teacher_data'] = NULL;
        }

        if (isset($data['user_data']['password']) AND $data['user_data']['password'] <> ''){
            $data['user_data']['password'] = '*'.strtoupper(hash('sha512',pack('H*',hash('sha512', $data['user_data']['password']))));
		}else{
            $rules['password'] = "if_exist";
            unset($data['user_data']['password']);
		}

		$validation->reset();
		$validation->setRules($rules);
		if (!$validation->run($data['user_data'])){
			// handle validation errors
			//$prepared['validation_list'] = $validation->listErrors();
			//$response['message'] = implode('</br>', $this->model->errors());
			$response['message'] = implode('</br>', $validation->getErrors());
            $response['json'] = $validation->getErrors();
		}else{
			$response['message'] = 'Profile successfully saved';
			$files = $this->request->getFiles();
			$response['files'] = $files;
			if (isset($files['user']['image']) AND $files['user']['image']->isValid()){
				$file = $files['user']['image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'public/uploads/subscribers', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'public/uploads/subscribers/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'public/uploads/subscribers/' . $name);
				$data['user_data']['image'] = 'uploads/subscribers/' . $name;
			}
			if (isset($files['teacher']['image']) AND $files['teacher']['image']->isValid()){
				$file = $files['teacher']['image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'public/uploads/teachers', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'public/uploads/teachers/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'public/uploads/teachers/' . $name);
				$data['teacher_data']['image'] = 'uploads/teachers/' . $name;
			}
			if (isset($files['teacher']['cover_image']) AND $files['teacher']['cover_image']->isValid()){
				$file = $files['teacher']['cover_image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'public/uploads/teachers', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'public/uploads/teachers/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'public/uploads/teachers/' . $name);
				$data['teacher_data']['cover_image'] = 'uploads/teachers/' . $name;
			}
            if($data['user_data']['image_removed'] == 1){
                $data['user_data']['image'] = "";
            }
            if($data['teacher_data']['cover_image_removed'] == 1){
                $data['teacher_data']['cover_image'] = "";
            }
            if($data['teacher_data']['mob_cover_image_removed'] == 1){
                $data['teacher_data']['image'] = "";
            }
            unset($data['user_data']['image_removed']);
			$response['success'] = $this->model->save($data['user_data']);
			$response['inserted_id'] = $data['user_data']['id'] > 0 ? $data['user_data']['id'] : $this->model->getInsertID();

            if($data['teacher_data'] != NULL){
                $response['data']['teacher'] = $data['teacher_data'];
                $TeachersModel->save($data['teacher_data']);
            }
		}
		$response['data']['user'] = $data['user_data'];
		//echo json_encode($response);
		return $this->respond($response);
    }

    public function support()
    {
        $data['logged_user'] = $this->user;
		$data['settings'] = $this->settings;
        if(!isset($data['logged_user'])){
            return redirect()->to('/');
        }
		$data['current'] = $this->model->where(['id' => $data['logged_user']['id']])->first();

        $data['current']['image'] = base_url() . '/images/classes1.jpg';
		$data['current']['seo_title'] = 'Support | Nasleđe';
		$data['current']['seo_description'] = 'Nasleđe support';
		$data['current']['seo_keywords'] = 'Nasleđe support';

		return view('account/support_view', $data);
    }

    public function inicijative($page = 1)
    {
        $post = $this->request->getPost();
        if(isset($post['search_term'])){
            $search = trim($post['search_term']);
        }else{
            $search = NULL;
        }
        $InitiativesModel = model('InitiativesModel');
        $data['logged_user'] = $this->user;
		$data['settings'] = $this->settings;

        if(!isset($data['logged_user'])){
            return redirect()->to('/');
        }

        $data['all_initiatives'] = $InitiativesModel->all_initiatives($page * session('per_page') - session('per_page'), session('per_page'), $search, "sort, initiatives.updated_at desc");
        $data['initiatives_count'] = count($InitiativesModel->all_initiatives(0, 10000, $search, "sort, initiatives.updated_at desc"));
        $data['search_term'] = $search;
        $data['page'] = $page;

        return view('account/initiatives/index_view', $data);
    }
    public function pogledaj_inicijativu($id = NULL)
    {
        $post = $this->request->getPost();
        if(isset($post['search_term'])){
            $search = trim($post['search_term']);
        }else{
            $search = NULL;
        }
        $InitiativesModel = model('InitiativesModel');
        $data['logged_user'] = $this->user;
		$data['settings'] = $this->settings;

        if(!isset($data['logged_user']) OR !isset($id)){
            return redirect()->to('/');
        }

        $data['current'] = $InitiativesModel->current($id);
        $data['gallery'] = $InitiativesModel->get_gallery($id);

        return view('account/initiatives/single_view', $data);
    }
    public function resources($page = 1)
    {
        $post = $this->request->getPost();
        if(isset($post['search_term'])){
            $search = trim($post['search_term']);
        }else{
            $search = NULL;
        }
        $ResourcesModel = model('ResourcesModel');
        $data['logged_user'] = $this->user;
		$data['settings'] = $this->settings;

        if(!isset($data['logged_user'])){
            return redirect()->to('/');
        }

        $data['all_resources'] = $ResourcesModel->all_resources($page * session('per_page') - session('per_page'), session('per_page'), $search, "resources.title asc");
        $data['resources_count'] = count($ResourcesModel->all_resources(0, 10000, $search, "resources.title asc"));
        $data['search_term'] = $search;
        $data['page'] = $page;

        return view('account/resources/index_view', $data);
    }
}