<?php namespace App\Controllers\Admin;

use App\Models\EmailModel;
use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\I18n\Time;

class Subscribers extends Admincontroller
{
	use ResponseTrait;

	public function __construct() {
		parent::__construct();
		$this->model = model('SubscribersModel');
	}

    public function index()
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/classes');
        }
        $data['all_subscribers'] = $this->model->all_subscribers(0, session('per_page'));
        $data['subscribers_count'] = $this->model->countAllResults();
        $data['sort_by'] = "Date Joined";
        $data['page'] = 1;

        echo view('admin/subscribers/index_view', $data);
    }

    public function non_subscribers()
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/classes');
        }
        $data['all_subscribers'] = $this->model->all_subscribers(0, session('per_page'));
        $data['subscribers_count'] = $this->model->countAllResults();
        $data['sort_by'] = "Date Joined";
        $data['page'] = 1;

        echo view('admin/subscribers/index_view', $data);
    }

    public function all_subscribers()
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/classes');
        }
        $data['all_subscribers'] = $this->model->all_subscribers(0, session('per_page'));
        $data['subscribers_count'] = $this->model->countAllResults();
        $data['sort_by'] = "Date Joined";
        $data['page'] = 1;

        echo view('admin/subscribers/index_view', $data);
    }

    public function page($page = 1)
    {
        $post = $this->request->getPost();
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;

        $data['all_subscribers'] = $this->model->all_subscribers(($page * session('per_page')) - session('per_page'), session('per_page'));
        $data['subscribers_count'] = $this->model->countAllResults();
        $data['sort_by'] = "Date Added";
        $data['page'] = $page;

        echo view('admin/subscribers/index_view', $data);
    }

    public function search()
    {
        $data = $this->request->getPost();
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/classes');
        }

        // $data['all_subscribers'] = $this->model->like('firstname', $data['search_term'])->like('lastname', $data['search_term'])->findAll();
        $data['all_subscribers'] = $this->model->query("SELECT *
                                        FROM subscribers
                                        WHERE deleted_at IS NULL
                                        AND
                                        (
                                            MATCH(firstname) AGAINST('+{$data['search_term']}*' IN BOOLEAN MODE)
                                            OR
                                            MATCH(lastname) AGAINST('+{$data['search_term']}*' IN BOOLEAN MODE)
                                            OR
                                            MATCH(email) AGAINST('+{$data['search_term']}*' IN BOOLEAN MODE)
                                        )
                                        ORDER BY firstname asc")->getResultArray();

        $data['subscribers_count'] = count($data['all_subscribers']);
        $data['sort_by'] = "Date Joined";
        $data['page'] = 1;

        echo view('admin/subscribers/index_view', $data);
    }

    public function sort_by($type = 'subscribers.title', $direction = 'desc')
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/classes');
        }

        $data['all_subscribers'] = $this->model->query("SELECT subscribers.*
                                        FROM subscribers
                                        WHERE subscribers.deleted_at IS NULL
                                        ORDER BY " . $type. " " . $direction . "")->getResultArray();
        $data['subscribers_count'] = count($data['all_subscribers']);
        $types = array(
            "subscribers.created_atdesc" => "Date Joined",
            "subscribers.firstnameasc" => "Ascending",
            "subscribers.firstnamedesc" => "Descending",
        );
        $data['sort_by'] = $types[$type.$direction];
        $data['page'] = 1;
		echo view('admin/subscribers/index_view', $data);
    }

    public function datatable()
    {
		$post = $this->request->getPost();
		$draw = $post['draw'];
		$row = $post['start'];

		$rowperpage = $post['length']; // Rows display per page
		$columnIndex = $post['order'][0]['column']; // Column index
		$columnName = $post['columns'][$columnIndex]['data']; // Column name
		$columnSortOrder = $post['order'][0]['dir']; // asc or desc
		$searchValue = $post['search']['value']; // Search value


		$db      = \Config\Database::connect();
		$sql = "SELECT
			subscribers.*,
			IF(subscribers.deleted_at IS NULL, 0, 1) as deleted
			FROM subscribers
			WHERE 1 ";
		$query = $db->query($sql);
		$data = $query->getResult();
		$totalRecords = count($data);

		if (session()->has('filter_table'))
		{
			$filter = session()->filter_table;
			if(isset($filter['vreme']) AND $filter['vreme'] <> ''){
				$sql .= " AND users.created_at > '" . $filter['vreme'] . "'";
			}
			if(isset($filter['vrsta_potvrde']) AND $filter['vrsta_potvrde'] <> ''){
				$sql .= " AND users.vrsta_potvrde = '" . $filter['vrsta_potvrde'] . "'";
			}
		}
		if($searchValue != ''){
			$sql .= " AND (
				subscribers.id LIKE '%" . $searchValue . "%'
				OR subscribers.title LIKE '%" . $searchValue . "%'
				) ";
		}
		$query = $db->query($sql);
		$data = $query->getResult();
		$totalRecordwithFilter = count($data);
		$sql .= " ORDER BY " . $columnName . " " . $columnSortOrder;
		$sql .= " LIMIT " . $row . "," . $rowperpage;
		$query = $db->query($sql);
		$data_final = $query->getResult();
		$response = array(
		  "mrnj" => $sql,
		  "draw" => intval($draw),
		  "iTotalRecords" => $totalRecords,
		  "iTotalDisplayRecords" => $totalRecordwithFilter,
		  "aaData" => $data_final
		);
		echo json_encode($response, JSON_PRETTY_PRINT);
    }

    public function edit($edit_id = 0)
    {
        $teachers_model = model('TeachersModel');
        $data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/classes');
        }
        $data['current'] = $this->model->where(['id' => $edit_id])->first();
        $teacher = $teachers_model->query("SELECT * FROM teachers WHERE deleted_at IS NULL AND email = '" . $data['current']['email'] . "'")->getFirstRow('array');

        $data['current']['is_teacher'] = isset($teacher['id']) ? 1 : 0;

		return view('admin/subscribers/edit_view', $data);
    }

    public function reset_pass()
    {
		$data = $this->request->getPost();
		if (isset($data['password']) AND $data['password'] <> ''){
			$data['password'] = '*'.strtoupper(hash('sha512',pack('H*',hash('sha512', $data['password']))));
		}

                    if($data['id'] == 0){
                $response['success'] = $this->model->insert($data);
            }else{
                $response['success'] = $this->model->update($data['id'], $data);
            }


		return $this->respond($response);
    }

    public function send_verification_link($id = 0)
    {
		$EmailModel = new EmailModel();

        if($id == 0){
            return;
        }
		$response = $EmailModel->send_verification_link($id);

		return $this->respond($response);
    }

    public function save()
    {
		$validation =  \Config\Services::validation();
		$rules = $this->model->validationRules;
		$data = $this->request->getPost();

        unset($rules['password']);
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
			$files = $this->request->getFiles();
			$response['files'] = $files;
			if (isset($files['image']) AND $files['image']->isValid()){
				$file = $files['image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'public/uploads/subscribers', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'public/uploads/subscribers/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'public/uploads/subscribers/' . $name, 98);
				$data['image'] = 'uploads/subscribers/' . $name;
			}
            foreach($data as $key => $single_field){
                if(is_array($single_field)){
                    $data[$key] = json_encode($single_field);
                }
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