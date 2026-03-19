<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\I18n\Time;

class Teachers extends Admincontroller
{
	use ResponseTrait;

	public function __construct() {
		parent::__construct();
		$this->model = model('TeachersModel');
	}

    public function index()
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/classes');
        }

        $data['all_teachers'] = $this->model->all_teachers(0, session('per_page'));
        $data['teachers_count'] = $this->model->countAllResults();
        $data['sort_by'] = "Date Joined";
        $data['page'] = 1;

        echo view('admin/teachers/index_view', $data);
    }

    public function page($page = 1)
    {
        $post = $this->request->getPost();
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;

        $data['all_teachers'] = $this->model->all_teachers(($page * session('per_page')) - session('per_page'), session('per_page'));
        $data['teachers_count'] = $this->model->countAllResults();
        $data['sort_by'] = "Date Added";
        $data['page'] = $page;

        echo view('admin/teachers/index_view', $data);
    }

    public function search()
    {
        $data = $this->request->getPost();
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/classes');
        }

        // $data['all_teachers'] = $this->model->like('title', $data['search_term'])->findAll();
        $data['all_teachers'] = $this->model->query("SELECT  teachers.*, COALESCE(x.cnt,0) AS classes_count
                                        FROM  teachers
                                        LEFT JOIN (SELECT teacher, count(*) as cnt FROM classes GROUP BY teacher) x on x.teacher = teachers.id
                                        WHERE  teachers.deleted_at IS NULL
                                        AND (teachers.firstname LIKE '%" . $data['search_term'] . "%' OR teachers.lastname LIKE '%" . $data['search_term'] . "%')
                                        ORDER BY  teachers.updated_at desc")->getResultArray();
        $data['teachers_count'] = $this->model->like('firstname', $data['search_term'])->countAllResults();
        $data['sort_by'] = "Date Joined";
        $data['page'] = 1;

        echo view('admin/teachers/index_view', $data);
    }

    public function sort_by($type = 'teachers.firstname', $direction = 'desc')
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/classes');
        }

        $data['all_teachers'] = $this->model->query("SELECT  teachers.*, COALESCE(x.cnt,0) AS classes_count
                                        FROM  teachers
                                        LEFT JOIN (SELECT teacher, count(*) as cnt FROM classes GROUP BY teacher) x on x.teacher = teachers.id
                                        WHERE  teachers.deleted_at IS NULL
                                        ORDER BY " . $type. " " . $direction . "")->getResultArray();
        $data['teachers_count'] = count($data['all_teachers']);
        $types = array(
            "teachers.created_atdesc" => "Date Joined",
            "teachers.firstnameasc" => "Ascending",
            "teachers.firstnamedesc" => "Descending",
        );
        $data['sort_by'] = $types[$type.$direction];
        $data['page'] = 1;
		echo view('admin/teachers/index_view', $data);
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
			teachers.*,
			IF(teachers.deleted_at IS NULL, 0, 1) as deleted
			FROM teachers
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
				teachers.id LIKE '%" . $searchValue . "%'
				OR teachers.firstname LIKE '%" . $searchValue . "%'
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
		$usertypes = model('UsertypesModel');
        $data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/classes');
        }

        $data['all_teachers'] = $this->model->findAll();
		$data['usertypes'] = $usertypes->orderBy('title', 'asc')->findAll();

        $db = \Config\Database::connect();
		$data['machines'] = $db->query('SELECT * FROM machines')->getResultArray();
		$data['difficulty'] = $db->query('SELECT * FROM difficulty')->getResultArray();
		$data['body_parts'] = $db->query('SELECT * FROM body_parts')->getResultArray();
		$data['accessories'] = $db->query('SELECT * FROM accessories')->getResultArray();
		$data['current'] = $this->model->where(['id' => $edit_id])->first();

		/*
		echo '<pre>';
		var_dump($data);
		die();
		*/

		return view('admin/teachers/edit_view', $data);
    }
    public function save()
    {
		$validation =  \Config\Services::validation();
		$rules = $this->model->validationRules;
		$data = $this->request->getPost();

        if($data['password'] == ""){
            $rules['password'] = "if_exist";
            unset($data['password']);
        }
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
				$file->move(ROOTPATH . 'public/uploads/teachers', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'public/uploads/teachers/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'public/uploads/teachers/' . $name, 98);
				$data['image'] = 'uploads/teachers/' . $name;
			}
			if (isset($files['cover_image']) AND $files['cover_image']->isValid()){
				$file = $files['cover_image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'public/uploads/teachers', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'public/uploads/teachers/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'public/uploads/teachers/' . $name, 98);
				$data['cover_image'] = 'uploads/teachers/' . $name;
			}
			if (isset($files['mob_cover_image']) AND $files['mob_cover_image']->isValid()){
				$file = $files['mob_cover_image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'public/uploads/teachers', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'public/uploads/teachers/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'public/uploads/teachers/' . $name, 98);
				$data['mob_cover_image'] = 'uploads/teachers/' . $name;
			}
            if(!isset($data['machine'])){ $data['machine'] = ''; }
            if(!isset($data['difficulty'])){ $data['difficulty'] = ''; }

            if($data['image_removed'] == 1){
                $data['image'] = "";
            }
            unset($data['image_removed']);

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