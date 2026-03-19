<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\I18n\Time;

class Applications extends Admincontroller
{
	use ResponseTrait;

	public function __construct() {
		parent::__construct();
		$this->model = model('ApplicationsModel');
	}

    public function index()
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/classes');
        }
        $data['all_applications'] = $this->model->all_applications(0, session('per_page'), NULL, 'applications.id desc');
        $data['applications_count'] = $this->model->countAllResults();
        $data['sort_by'] = "Date Added";
        $data['page'] = 1;

        echo view('admin/applications/index_view', $data);
    }

    public function page($page = 1)
    {
        $post = $this->request->getPost();
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;

        $data['all_applications'] = $this->model->all_applications(($page * session('per_page')) - session('per_page'), session('per_page'));
        $data['applications_count'] = $this->model->countAllResults();
        $data['sort_by'] = "Date Added";
        $data['page'] = $page;

        echo view('admin/applications/index_view', $data);
    }

    public function search()
    {
        $teachers_model = model('TeachersModel');
        $data = $this->request->getPost();
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/pages');
        }

        $db = \Config\Database::connect();
		// $data['machines'] = $db->query('SELECT * FROM machines')->getResultArray();
        $data['all_teachers'] = $teachers_model->findAll();
        // $data['all_applications'] = $this->model->like('title', $data['search_term'])->findAll();
        $data['all_applications'] = $this->model->all_applications(0, 0, $data['search_term']);
        $data['applications_count'] = $this->model->like('title', $data['search_term'])->countAllResults();
        $data['sort_by'] = "Date Added";
        $data['page'] = 1;

        echo view('admin/applications/index_view', $data);
    }

    public function sort_by($type = 'applications.title', $direction = 'desc')
    {
        $teachers_model = model('TeachersModel');
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/classes');
        }

        $db = \Config\Database::connect();
		// $data['machines'] = $db->query('SELECT * FROM machines')->getResultArray();

        $data['all_applications'] = $this->model->all_applications(0, 0, NULL, ($type. " " . $direction));
        $data['applications_count'] = count($data['all_applications']);
        $types = array(
            "applications.datedesc" => "Date Added",
            "applications.titleasc" => "Ascending",
            "applications.titledesc" => "Descending",
            "countViewdesc" => "Popularity",
            "classRatedesc" => "Best Rated"
        );
        $data['all_teachers'] = $teachers_model->findAll();
        $data['sort_by'] = $types[$type.$direction];
        $data['page'] = 1;
		echo view('admin/applications/index_view', $data);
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
			applications.*,
			IF(applications.deleted_at IS NULL, 0, 1) as deleted
			FROM applications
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
				applications.id LIKE '%" . $searchValue . "%'
				OR applications.title LIKE '%" . $searchValue . "%'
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
        $teachers_model = model('TeachersModel');

        $data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/classes');
        }
        // $db = \Config\Database::connect();
		// $data['machines'] = $db->query('SELECT * FROM machines')->getResultArray();
		// $data['difficulty'] = $db->query('SELECT * FROM difficulty')->getResultArray();
		// $data['body_parts'] = $db->query('SELECT * FROM body_parts')->getResultArray();
        // $data['all_teachers'] = $db->query('SELECT *, COALESCE(x.cnt,0) AS countClasses
        //                                     FROM teachers
        //                                     LEFT OUTER JOIN (SELECT teacher, count(*) AS cnt FROM classes WHERE deleted_at IS NULL GROUP BY teacher) x ON x.teacher = teachers.id
        //                                     HAVING countClasses > 0
        //                                     ORDER BY firstname ASC
        //                                   ')->getResultArray();
		// $current_machines = $db->query("SELECT * FROM applications_machine WHERE applications_id = " . $edit_id)->getResultArray();
        // if(!empty($current_machines)){
        //     foreach($current_machines as $k => $single){
        //         $data['current_machines'][] = $single['applications_machine'] ;
        //     }
        // }else{
        //     $data['current_machines'] = 0;
        // }
		// $current_body_parts = $db->query("SELECT * FROM applications_body_parts WHERE applications_id = " . $edit_id)->getResultArray();
        // if(!empty($current_body_parts)){
        //     foreach($current_body_parts as $k => $single){
        //         $data['current_body_parts'][] = $single['applications_body_parts'] ;
        //     }
        // }else{
        //     $data['current_body_parts'] = 0;
        // }

        $data['current'] = $this->model->where(['id' => $edit_id])->first();

		return view('admin/applications/edit_view', $data);
    }

    public function search_airport()
	{
		$data = $this->request->getPost();
		$serachterm = $data['keyword'];

		$result['success'] = TRUE;
		$search_query = "";
		if ($serachterm <> '') {
			//$search_query = " HAVING t1.title LIKE '%first%' ";
			$search_query .= " HAVING t1.title LIKE '%" . $serachterm . "%' ";
		}

		$result['airports'] = $this->model->query("SELECT id, ident, municipality, iata_code, name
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

    public function save()
    {
        $email_model = model('EmailModel');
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
			$files = $this->request->getFiles();
			$response['files'] = $files;
            $old_id = $data['id'];
			if (isset($files['image']) AND $files['image']->isValid()){
				$file = $files['image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'uploads/applications', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'uploads/applications/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'uploads/applications/' . $name, 98);
				$data['image'] = 'uploads/applications/' . $name;
			}
			if (isset($files['cover_image']) AND $files['cover_image']->isValid()){
				$file = $files['cover_image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'uploads/applications', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'uploads/applications/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'uploads/applications/' . $name, 98);
				$data['cover_image'] = 'uploads/applications/' . $name;
			}
			if (isset($files['mob_cover_image']) AND $files['mob_cover_image']->isValid()){
				$file = $files['mob_cover_image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'uploads/applications', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'uploads/applications/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'uploads/applications/' . $name, 98);
				$data['mob_cover_image'] = 'uploads/applications/' . $name;
			}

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

            if(isset($data['departure_date']) AND Time::createFromFormat("m/d/Y" , $data['departure_date']))
            {
                $tmp = Time::createFromFormat("m/d/Y" , $data['departure_date']);
                $data['departure_date'] = $tmp->toDateTimeString('Y-m-d');
            }
            if(isset($data['return_date']) AND Time::createFromFormat("m/d/Y" , $data['return_date']))
            {
                $tmp = Time::createFromFormat("m/d/Y" , $data['return_date']);
                $data['return_date'] = $tmp->toDateTimeString('Y-m-d');
            }

                        if($data['id'] == 0){
                $response['success'] = $this->model->insert($data);
            }else{
                $response['success'] = $this->model->update($data['id'], $data);
            }

			$response['inserted_id'] = $data['id'] > 0 ? $data['id'] : $this->model->getInsertID();

            if($response['success'] AND $old_id == 0){
                // GLOBAL NOTIFICATION EMAIL TO TEAM
                $subject = 'New Client submited';
                $data_template = [
                    'title' => $data['title'],
                    'id' => $response['inserted_id']
                ];
                $template = 'front/email_templates/new-client-group-email';
                $to = 'kyle@smartflyer.com,angelina@Digitalizovano Nasledje.agency,ksassistant@smartflyer.com';
                // $to = 'dragan@Digitalizovano Nasledje.agency';
                // $to = 'kekacbreee@gmail.com';
                $response['questionnaire_email_sent'] = $email_model->send_template($to, FALSE, $subject, $data_template, $template);
            }

            $response['saved_data'] = $data;

            foreach($data as $key => $single_field){
                if(is_array($single_field)){
                    $db      = \Config\Database::connect();
                    $builder = $db->table('applications_' . $key);
                    $builder->delete(['applications_id' => $data['id']]);
                    $fields = array();
                    foreach($single_field as $k => $v){
                        $fields[] = array(
                            'applications_id' => $response['inserted_id'],
                            'applications_' . $key => $v,
                            'date' => date('Y-m-d'),
                        );
                    }
                    if (count($fields) > 0){
                        $builder->insertBatch($fields);
                    }
                }
            }
        }
		$response['data'] = $data;
		//echo json_encode($response);
		return $this->respond($response);
    }
}