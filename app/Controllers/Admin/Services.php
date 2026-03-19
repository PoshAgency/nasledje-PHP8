<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\I18n\Time;

class Services extends Admincontroller
{
	use ResponseTrait;

	public function __construct() {
		parent::__construct();
		$this->model = model('ServicesModel');
	}

    public function index()
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/services');
        }

        // $data['all_services'] = $this->model->all_services(0, session('per_page'));
        $data['all_services'] = $this->model->all_services(0, session('per_page'), NULL, "sort, services.updated_at desc");
        $data['services_count'] = count($this->model->all_services());
        $data['sort_by'] = "Date Added";
        $data['page'] = 1;

        echo view('admin/services/index_view', $data);
    }

    public function page($page = 1)
    {
        $post = $this->request->getPost();
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;

        $data['all_services'] = $this->model->all_services(($page * session('per_page')) - session('per_page'), session('per_page'), NULL, "sort, services.updated_at desc", 1);
        $data['services_count'] = count($this->model->all_services());
        $data['sort_by'] = "Date Added";
        $data['page'] = $page;

        echo view('admin/services/index_view', $data);
    }

    public function search()
    {
        $data = $this->request->getPost();
        $data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/services');
        }

        $data['all_services'] = $this->model->all_services(0, 9, $data['search_term'], "sort, services.updated_at desc", 1);
        $data['services_count'] = $this->model->like('title', $data['search_term'])->countAllResults();
        $data['sort_by'] = "Date Added";
        $data['page'] = 1;

        echo view('admin/services/index_view', $data);
    }

    public function sort_by($type = 'services.title', $direction = 'desc')
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/services');
        }
        $teachers_model = model('TeachersModel');
		// $data = $this->request->getPost();
        $data['all_services'] = $this->model->all_services(0, session('per_page'), NULL, $type. " " . $direction, 1);
        // $data['all_services'] = $this->model->query("SELECT services.*
        //                                 FROM services
        //                                 WHERE services.deleted_at IS NULL
        //                                 ORDER BY " . $type. " " . $direction . "")->getResultArray();
        $data['services_count'] = count($this->model->all_services());
        $types = array(
            "services.created_atdesc" => "Date Added",
            "services.titleasc" => "Ascending",
            "services.titledesc" => "Descending"
        );
        $data['all_teachers'] = $teachers_model->findAll();
        $data['sort_by'] = $types[$type.$direction];
        $data['page'] = 1;
		echo view('admin/services/index_view', $data);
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
			services.*,
			IF(services.deleted_at IS NULL, 0, 1) as deleted
			FROM services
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
				services.id LIKE '%" . $searchValue . "%'
				OR services.title LIKE '%" . $searchValue . "%'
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
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/services');
        }

        $data['current']  = $this->model->where(['id' => $edit_id])->first();
        $data['sections'] = $this->model->query("SELECT * FROM services_sections WHERE services_id = " .  $edit_id . " ORDER BY sort asc")->getResultArray();
        $data['goals'] = $this->model->query("SELECT * FROM services_goals WHERE services_id = " .  $edit_id . "")->getResultArray();
		$data['gallery'] = $this->model->get_gallery($edit_id);


		// echo '<pre>';
		// var_dump($data);
		// die();

		return view('admin/services/edit_view', $data);
    }

    public function save()
    {
        $ServicesSectionsModel = model('ServicesSectionsModel');
        $ServicesGoalsModel = model('ServicesGoalsModel');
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
			$response['message'] = 'Data successfully saved';
			$files = $this->request->getFiles();
			$response['files'] = $files;
			if (isset($files['image']) AND $files['image']->isValid()){
				$file = $files['image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'uploads/services', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'uploads/services/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'uploads/services/' . $name, 98);
				$data['image'] = 'uploads/services/' . $name;
			}
			if (isset($files['cover_image']) AND $files['cover_image']->isValid()){
				$file = $files['cover_image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'uploads/services', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'uploads/services/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'uploads/services/' . $name, 98);
				$data['cover_image'] = 'uploads/services/' . $name;
			}
			if (isset($files['mob_cover_image']) AND $files['mob_cover_image']->isValid()){
				$file = $files['mob_cover_image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'uploads/services', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'uploads/services/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'uploads/services/' . $name, 98);
				$data['mob_cover_image'] = 'uploads/services/' . $name;
			}
            if($data['image_removed'] == 1){
                $data['image'] = "";
            }
            unset($data['image_removed']);

            // if($data['cover_image_removed'] == 1){
            //     $data['cover_image'] = "";
            // }
            // unset($data['cover_image_removed']);

            // if($data['mob_cover_image_removed'] == 1){
            //     $data['mob_cover_image'] = "";
            // }
            // unset($data['mob_cover_image_removed']);
            if(isset($data['updated_at']) AND Time::createFromFormat("m/d/Y" , $data['updated_at'], 'America/Los_Angeles'))
            {
                $tmp = Time::createFromFormat("m/d/Y" , $data['updated_at'], 'America/Los_Angeles');
                $data['updated_at'] = $tmp->toDateString('Y-m-d H:i:s');
            }
            // if(isset($data['date_to']) AND Time::createFromFormat("m/d/Y" , $data['date_to'], 'America/Los_Angeles'))
            // {
            //     $tmp = Time::createFromFormat("m/d/Y" , $data['date_to'], 'America/Los_Angeles');
            //     $data['date_to'] = $tmp->toDateString('Y-m-d');
            // }

            if($data['id'] == 0){
                $response['success'] = $this->model->insert($data);
            }else{
                $response['success'] = $this->model->update($data['id'], $data);
            }
			$response['inserted_id'] = $data['id'] > 0 ? $data['id'] : $this->model->getInsertID();

			if (isset($data['image_title']) AND count($data['image_title']) > 0){
				$data['gallery'] = array();
				foreach ($data['image_title'] as $key => $title) {
					$image = $files['image_file'][$key];
					if ($image->isValid()){
						$file = $image;
						$response['ClientExtension'] = $file->getClientExtension();
						$response['guessExtension'] = $file->guessExtension();
						$response['getClientMimeType'] = $file->getClientMimeType();
						$response['getMimeType'] = $file->getMimeType();
						$name = 'gal_' . $file->getRandomName();
						$file->move(ROOTPATH . 'uploads/services', $name);
						$data['gallery'][] = array(
							'page_id' => $response['inserted_id'],
							'title' => ($title <> '') ? $title : '',
							'url' => 'uploads/services/' . $name,
						);
					}else if(isset($data['image_url'][$key]) AND $data['image_url'][$key] <> ''){
						$data['gallery'][] = array(
							'page_id' => $response['inserted_id'],
							'title' => ($title <> '') ? $title : 'OLD NAME',
							'url' => $data['image_url'][$key],
						);
					}
				}
				$response['ins_gal'] = $this->model->add_gallery($response['inserted_id'], $data['gallery']);
			}
            unset($data['gallery']);
            foreach($data as $key => $single_field){
                if(is_array($single_field)){
                    $fields = array();
                    foreach($single_field as $k => $v){
                        if(is_array($v)){
                            $v['services_id'] = $response['inserted_id'];
                            $fields[] = $v;
                            // echo '<pre>';
                            // var_dump($v);
                        }
                    }
                    // $fields = $fields[0];
                    if($key == 'goals' AND count($fields) > 0){
                        foreach($fields as $kk => $f){
                            $response[$kk]['save_goals'] = $ServicesGoalsModel->save($f);
                        }
                    }
                    if($key == 'sections' AND count($fields) > 0){
                        foreach($fields as $kk => $f){
                            // $sect_image = $files['sections'][$kk+1]['image'];
                            // if ($sect_image->isValid()){
                            //     $file = $sect_image;
                            //     $response['ClientExtension'] = $file->getClientExtension();
                            //     $response['guessExtension'] = $file->guessExtension();
                            //     $response['getClientMimeType'] = $file->getClientMimeType();
                            //     $response['getMimeType'] = $file->getMimeType();
                            //     $name = 'sect_' . $file->getRandomName();
                            //     $file->move(ROOTPATH . 'uploads/services', $name);
                            //     $f['image'] = 'uploads/services/' . $name;
                            // }
                            // if($f['image_removed'] == 1){
                            //     $f['image'] = "";
                            // }
                            $response['sections'][$kk]['save_sections'] = $ServicesSectionsModel->save($f);
                            $response['sections'][$kk]['save_sections_id'] = $f['id'] > 0 ? (int)$f['id'] : $ServicesSectionsModel->getInsertID();
                        }
                    }
                }
            }
            // echo '<pre>';
            // print_r($fields);
            // echo '<br>------------<br>';
            // die();

		}
		$response['data'] = $data;
		//echo json_encode($response);
		return $this->respond($response);
    }

    public function sort_table()
    {
        $data = $this->request->getPost();
        $data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/services');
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


    public function delete_record($record_id = 0, $ajax = FALSE)
    {
		if ($record_id > 0)
		{
			$response['success'] = $this->model->delete($record_id);
		}
		return redirect()->to(site_url('admin/services'));
    }
    public function remove_section($id = 0)
    {
        $ServicesSectionsModel = model('ServicesSectionsModel');

        if ($id > 0){
			$response['success'] = $ServicesSectionsModel->delete($id);
		}
		return $this->respond($response);
    }
    public function remove_goal($id = 0)
    {
        $ServicesGoalsModel = model('ServicesGoalsModel');

        if ($id > 0){
			$response['success'] = $ServicesGoalsModel->delete($id);
		}
		return $this->respond($response);
    }
}