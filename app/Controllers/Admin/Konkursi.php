<?php namespace App\Controllers\Admin;

use App\Models\EmailModel;
use App\Models\KonkursiAssigneeModel;
use App\Models\KonkursiIzvestajiModel;
use App\Models\KonkursiIzvestajiSubmitedModel;
use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\I18n\Time;

class Konkursi extends Admincontroller
{
	use ResponseTrait;

	public function __construct() {
		$this->model = model('KonkursiModel');
        $this->learn = TRUE;
	}

    public function index()
    {
        $KonkursiIzvestajiModel =  new KonkursiIzvestajiModel();
        $KonkursiIzvestajiSubmitedModel = new KonkursiIzvestajiSubmitedModel();
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/konkursi');
        }

        // $data['all_konkursi'] = $this->model->all_konkursi(0, session('per_page'));
        $data['all_konkursi'] = $this->model->all_konkursi(0, session('per_page'), NULL, "sort, konkursi.created_at desc");
        $data['konkursi_count'] = count($this->model->findAll());
        $data['sort_by'] = "First round";
        $data['page'] = 1;

        foreach ($data['all_konkursi'] as $key => $value) {
            $data['all_konkursi'][$key]['izvestaji'] = $KonkursiIzvestajiModel->where(['konkurs_id' => $value['id']])->findAll();
            if(isset($data['all_konkursi'][$key]['izvestaji']) AND is_array($data['all_konkursi'][$key]['izvestaji']) AND count($data['all_konkursi'][$key]['izvestaji']) > 0){
                foreach ($data['all_konkursi'][$key]['izvestaji'] as $key2 => $value2) {
                    $data['all_konkursi'][$key]['izvestaji'][$key2]['submited'] = $KonkursiIzvestajiSubmitedModel->query("SELECT konkursi_izvestaji_submited.*, 
                        CONCAT(subscribers.firstname, ' ', subscribers.lastname) AS user_name
                        FROM konkursi_izvestaji_submited
                        LEFT JOIN subscribers ON subscribers.id = konkursi_izvestaji_submited.user_id
                        LEFT JOIN konkursi_izvestaji ON konkursi_izvestaji.id = konkursi_izvestaji_submited.izvestaj_id
                        WHERE konkursi_izvestaji_submited.izvestaj_id = " . $value2['id'] . "
                        AND konkursi_izvestaji_submited.konkurs_id = " . $value['id'] . ""
                    )->getResultArray();
                }
            }
        }


        echo view('admin/konkursi/index_view', $data);
    }

    public function izvestaji()
    {
        $KonkursiIzvestajiModel = model('KonkursiIzvestajiModel');
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/konkursi');
        }

        // $data['all_konkursi'] = $this->model->all_konkursi(0, session('per_page'));
        $data['all_izvestaji'] = $KonkursiIzvestajiModel->where('status', 0)->orderBy('created_at', 'desc')->paginate(12);
        $data['pagination'] = $KonkursiIzvestajiModel->pager;
        $data['izvestaji_count'] = count($data['all_izvestaji']);
        foreach ($data['all_izvestaji'] as $key => $single) {
            $konkurs = $this->model->query('SELECT * FROM konkursi WHERE id = ' . $single['konkurs_id'])->getRowArray();
            $data['all_izvestaji'][$key]['konkurs'] = $konkurs;
        }
        $data['sort_by'] = "First round";
        $data['page'] = 1;

        echo view('admin/konkursi/izvestaji_view', $data);
    }

    public function zavrseni()
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/konkursi');
        }

        // $data['all_konkursi'] = $this->model->all_konkursi(0, session('per_page'));
        $data['all_konkursi'] = $this->model->all_konkursi_closed(0, session('per_page'), NULL, "sort, konkursi.created_at desc");
        $data['konkursi_count'] = count($this->model->findAll());
        $data['sort_by'] = "First round";
        $data['page'] = 1;

        echo view('admin/konkursi/index_view', $data);
    }

    public function aktivni()
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/konkursi');
        }

        // $data['all_konkursi'] = $this->model->all_konkursi(0, session('per_page'));
        $data['all_konkursi'] = $this->model->all_konkursi_active(0, session('per_page'), NULL, "sort, konkursi.created_at desc");
        $data['konkursi_count'] = count($this->model->findAll());
        $data['sort_by'] = "First round";
        $data['page'] = 1;

        echo view('admin/konkursi/index_view', $data);
    }

    public function page($page = 1)
    {
        $post = $this->request->getPost();
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;

        $data['all_konkursi'] = $this->model->all_konkursi(($page * session('per_page')) - session('per_page'), session('per_page'), NULL, "sort, konkursi.created_at desc", 1);
        $data['konkursi_count'] = count($this->model->findAll());
        $data['sort_by'] = "First round";
        $data['page'] = $page;

        echo view('admin/konkursi/index_view', $data);
    }

    public function search()
    {
        $data = $this->request->getPost();
        $data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/konkursi');
        }

        $data['all_konkursi'] = $this->model->all_konkursi(0, 9, $data['search_term'], "sort, konkursi.updated_at desc", 1);
        $data['konkursi_count'] = $this->model->like('title', $data['search_term'])->countAllResults();
        $data['sort_by'] = "First round";
        $data['page'] = 1;

        echo view('admin/konkursi/index_view', $data);
    }

    public function sort_by($type = 'konkursi.title', $direction = 'desc')
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/konkursi');
        }
        $teachers_model = model('TeachersModel');
		// $data = $this->request->getPost();
        $data['all_konkursi'] = $this->model->all_konkursi(0, session('per_page'), NULL, $type. " " . $direction, 1);
        // $data['all_konkursi'] = $this->model->query("SELECT konkursi.*
        //                                 FROM konkursi
        //                                 WHERE konkursi.deleted_at IS NULL
        //                                 ORDER BY " . $type. " " . $direction . "")->getResultArray();
        $data['konkursi_count'] = count($this->model->findAll());
        $types = array(
            "konkursi.first_rounddesc" => "First round",
            "konkursi.second_rounddesc" => "Second round",
            "konkursi.titleasc" => "Ascending",
            "konkursi.titledesc" => "Descending"
        );
        $data['all_teachers'] = $teachers_model->findAll();
        $data['sort_by'] = $types[$type.$direction];
        $data['page'] = 1;
		echo view('admin/konkursi/index_view', $data);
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
			konkursi.*,
			IF(konkursi.deleted_at IS NULL, 0, 1) as deleted
			FROM konkursi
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
				konkursi.id LIKE '%" . $searchValue . "%'
				OR konkursi.title LIKE '%" . $searchValue . "%'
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
        $KonkursiIzvestajiModel = model('KonkursiIzvestajiModel');
        $SubscribersModel = model('SubscribersModel');
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/konkursi');
        }

        $data['current']  = $this->model->where(['id' => $edit_id])->first();
        $data['documents']  = $this->model->query('SELECT url FROM konkursi_documents WHERE konkurs_id = ' . $edit_id)->getResultArray();

        $data['applied_users'] = [];
        if($edit_id > 0){
            $data['applied_users'] = konkurs_users($edit_id);
            $data['reports_assigned'] = $KonkursiIzvestajiModel->where(['konkurs_id' => $edit_id])->findAll();
        }
        
        $data['users']  = $SubscribersModel->findAll();

        $data['sections'] = (isset($data['current']['sections']) AND $data['current']['sections'] != '') ? json_decode($data['current']['sections'], TRUE) : [];
        $data['additional'] = (isset($data['current']['additional']) AND $data['current']['additional'] != '') ? json_decode($data['current']['additional'], TRUE) : [];
		$data['gallery'] = $this->model->get_gallery($edit_id);

		return view('admin/konkursi/edit_view', $data);
    }

    public function save()
    {
        $KonkursiAssigneeModel = new KonkursiAssigneeModel();
        $EmailModel = new EmailModel();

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
				$file->move(ROOTPATH . 'uploads/konkursi', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'uploads/konkursi/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'uploads/konkursi/' . $name, 98);
				$data['image'] = 'uploads/konkursi/' . $name;
			}
			// if (isset($files['cover_image']) AND $files['cover_image']->isValid()){
			// 	$file = $files['cover_image'];
			// 	$response['ClientExtension'] = $file->getClientExtension();
			// 	$response['guessExtension'] = $file->guessExtension();
			// 	$response['getClientMimeType'] = $file->getClientMimeType();
			// 	$response['getMimeType'] = $file->getMimeType();
			// 	$name = $file->getRandomName();
			// 	$file->move(ROOTPATH . 'uploads/konkursi', $name);
			// 	// \Config\Services::image()
			// 	// 	->withFile(ROOTPATH . 'uploads/konkursi/' . $name)
			// 	// 	// ->resize(1000, 562, true, 'width')
			// 	// 	->save(ROOTPATH . 'uploads/konkursi/' . $name, 98);
			// 	$data['cover_image'] = 'uploads/konkursi/' . $name;
			// }
			if (isset($files['mob_cover_image']) AND $files['mob_cover_image']->isValid()){
				$file = $files['mob_cover_image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'uploads/konkursi', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'uploads/konkursi/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'uploads/konkursi/' . $name, 98);
				$data['mob_cover_image'] = 'uploads/konkursi/' . $name;
			}
            if($data['image_removed'] == 1){
                $data['image'] = "";
            }
            unset($data['image_removed']);

            // if($data['cover_image_removed'] == 1){
            //     $data['cover_image'] = "";
            // }
            // unset($data['cover_image_removed']);

            if($data['mob_cover_image_removed'] == 1){
                $data['mob_cover_image'] = "";
            }
            unset($data['mob_cover_image_removed']);
            if(isset($data['first_round']) AND $data['first_round'] != '' AND Time::createFromFormat("m/d/Y" , $data['first_round'], 'Europe/Belgrade'))
            {
                $tmp = Time::createFromFormat("m/d/Y" , $data['first_round'], 'Europe/Belgrade');
                $data['first_round'] = $tmp->toDateString('Y-m-d');
            }else{
                unset($data['first_round']);
            }
            if(isset($data['second_round']) AND $data['second_round'] != '' AND Time::createFromFormat("m/d/Y" , $data['second_round'], 'Europe/Belgrade'))
            {
                $tmp = Time::createFromFormat("m/d/Y" , $data['second_round'], 'Europe/Belgrade');
                $data['second_round'] = $tmp->toDateString('Y-m-d');
            }else{
                unset($data['second_round']);
            }

            if($this->learn){
                add_fields('konkursi', $data);
            }

            if(isset($data['old_status']) AND $data['old_status'] != $data['status'] AND isset($data['id']) AND $data['id'] > 0){
                if($data['old_status'] == 2 OR $data['old_status'] == "2"){
                    $response['verification_email'] = $EmailModel->send_approved_msg($data['id']);
                    unset($data['old_status']);
                }
            }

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
						$file->move(ROOTPATH . 'uploads/konkursi', $name);
						$data['gallery'][] = array(
							'page_id' => $response['inserted_id'],
							'title' => ($title <> '') ? $title : '',
							'url' => 'uploads/konkursi/' . $name,
							'sort' => $data['image_sort'][$key],
						);
					}else if(isset($data['image_url'][$key]) AND $data['image_url'][$key] <> ''){
						$data['gallery'][] = array(
							'page_id' => $response['inserted_id'],
							'title' => ($title <> '') ? $title : '',
							'url' => $data['image_url'][$key],
							'sort' => $data['image_sort'][$key],
						);
					}
				}
				$response['ins_gal'] = $this->model->add_gallery($response['inserted_id'], $data['gallery']);
                unset($data['image_file']);
                unset($data['image_title']);
                unset($data['image_sort']);
                unset($data['image_url']);
			}
            unset($data['gallery']);

            foreach($data as $key => $single_field){
                if(is_array($single_field)){
                    $db      = \Config\Database::connect();
                    $fields = array();
                    
                    if($key == 'asignee'){
                        $builder = $db->table('konkursi_assignee');
                        $builder->delete(['konkurs_id' => $data['id']]);
                        foreach($single_field as $k => $v){
                            $fields[] = array(
                                'konkurs_id' => $response['inserted_id'],
                                'user_id' => $v,
                                'status' => 0,
                            );
                        }
                    }else if($key == 'documents'){
                        $builder = $db->table('konkursi_documents');
                        $builder->delete(['konkurs_id' => $data['id']]);
                        foreach($single_field as $k => $v){
                            $fields[] = array(
                                'konkurs_id' => $response['inserted_id'],
                                'url' => $v
                            );
                        }
                    }else if($key == 'konkursi_izvestaji'){
                        // $builder = $db->table('konkursi_izvestaji');
                        $KonkursiIzvestajiModel = model('KonkursiIzvestajiModel');
                        foreach($single_field as $field_value_index => $field_value){
                            if(isset($field_value['date_to']) AND $field_value['date_to'] != '' AND Time::createFromFormat("m/d/Y" , $field_value['date_to'], 'Europe/Belgrade')){
                                $tmp = Time::createFromFormat("m/d/Y" , $field_value['date_to'], 'Europe/Belgrade');
                                $field_value['date_to'] = $tmp->toDateString('Y-m-d');
                            }
                            if(isset($field_value['id']) AND $field_value['id'] > 0){
                                $KonkursiIzvestajiModel->update($field_value['id'], $field_value);
                                $response['json']['konkursi_izvestaji_errors_update'] = $KonkursiIzvestajiModel->errors();                              
                            }else{
                                $KonkursiIzvestajiModel->insert($field_value);
                                $response['json']['konkursi_izvestaji_errors_insert'] = $KonkursiIzvestajiModel->errors();                              
                            }
                        }
                    }
                    if (count($fields) > 0){
                        $response['batch'] = $builder->insertBatch($fields);
                    }
                }
            }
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
            return redirect()->to('admin/konkursi');
        }

		$sorting = $data['sorting'];
        if(isset($data['model'])){
            $model = model($data['model']);
            if (count($sorting) > 0) {
                foreach ($sorting as $key => $single) {
                    $model->save($single);
                }
            }
        }else{
            if (count($sorting) > 0) {
                foreach ($sorting as $key => $single) {
                    $this->model->save($single);
                }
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
		return redirect()->to(site_url('admin/konkursi'));
    }

    public function duplicate($id = 0)
    {
		if ($id > 0)
		{
            $page = $this->model->where(['id' => $id])->first();

            $page['title'] = "DUPLICATE - " . rand(999, 9999) . ' - ' . $page['title'];
            $page['slug'] = $page['slug'] . '-' . rand(999, 9999) . "-duplicate";
            $page['id'] = 0;
            $this->model->insert($page);
            
            // echo '<pre>';
            // print_r($this->model->errors());
            // die();
            
            // if($this->model->getInsertID() == 0){
            //     return redirect()->to('admin/konkursi');
            // }else{                
                return redirect()->to('admin/konkursi');
                // return redirect()->to('admin/konkursi/edit/' . $this->model->getInsertID());
            // }
		}else{
            return redirect()->to('admin/konkursi');
        }
    }
}