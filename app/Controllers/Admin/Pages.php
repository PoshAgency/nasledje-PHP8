<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\I18n\Time;
use App\Models\PagesModel;

class Pages extends Admincontroller
{
	use ResponseTrait;

	public function __construct() {
		$this->model = new PagesModel();
        $this->learn = TRUE;
	}

    public function index()
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/pages');
        }

        // $data['all_pages'] = $this->model->all_pages(0, session('per_page'));
        $data['all_pages'] = $this->model->all_pages(0, session('per_page'), NULL, "sort, pages.updated_at desc");
        $data['pages_count'] = count($this->model->findAll());
        $data['sort_by'] = "Date Added";
        $data['page'] = 1;

        echo view('admin/pages/index_view', $data);
    }

    public function page($page = 1)
    {
        $post = $this->request->getPost();
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;

        $data['all_pages'] = $this->model->all_pages(($page * session('per_page')) - session('per_page'), session('per_page'), NULL, "sort, pages.updated_at desc", 1);
        $data['pages_count'] = count($this->model->findAll());
        $data['sort_by'] = "Date Added";
        $data['page'] = $page;

        echo view('admin/pages/index_view', $data);
    }

    public function search()
    {
        $data = $this->request->getPost();
        $data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/pages');
        }

        $data['all_pages'] = $this->model->all_pages(0, 9, $data['search_term'], "sort, pages.updated_at desc", 1);
        $data['pages_count'] = $this->model->like('title', $data['search_term'])->countAllResults();
        $data['sort_by'] = "Date Added";
        $data['page'] = 1;

        echo view('admin/pages/index_view', $data);
    }

    public function sort_by($type = 'pages.title', $direction = 'desc')
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/pages');
        }
        $teachers_model = model('TeachersModel');
		// $data = $this->request->getPost();
        $data['all_pages'] = $this->model->all_pages(0, session('per_page'), NULL, $type. " " . $direction, 1);
        // $data['all_pages'] = $this->model->query("SELECT pages.*
        //                                 FROM pages
        //                                 WHERE pages.deleted_at IS NULL
        //                                 ORDER BY " . $type. " " . $direction . "")->getResultArray();
        $data['pages_count'] = count($this->model->findAll());
        $types = array(
            "pages.created_atdesc" => "Date Added",
            "pages.titleasc" => "Ascending",
            "pages.titledesc" => "Descending"
        );
        $data['all_teachers'] = $teachers_model->findAll();
        $data['sort_by'] = $types[$type.$direction];
        $data['page'] = 1;
		echo view('admin/pages/index_view', $data);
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
			pages.*,
			IF(pages.deleted_at IS NULL, 0, 1) as deleted
			FROM pages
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
				pages.id LIKE '%" . $searchValue . "%'
				OR pages.title LIKE '%" . $searchValue . "%'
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
            return redirect()->to('admin/pages');
        }

        $data['current']  = $this->model->where(['id' => $edit_id])->first();
        $data['sections'] = $this->model->query("SELECT * FROM pages_sections WHERE pages_id = " .  $edit_id . "")->getResultArray();
        $data['additional'] = $this->model->query("SELECT * FROM pages_sections WHERE pages_id = " .  $edit_id . "")->getResultArray();
        $data['goals'] = $this->model->query("SELECT * FROM pages_goals WHERE pages_id = " .  $edit_id . "")->getResultArray();
		$data['gallery'] = $this->model->get_gallery($edit_id);

        /*
		echo '<pre>';
		var_dump($data);
		die();
		*/
		return view('admin/pages/edit_view', $data);
    }

    public function save()
    {
        $PagesSectionsModel = model('PagesSectionsModel');
        $PagesGoalsModel = model('PagesGoalsModel');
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
				$file->move(ROOTPATH . 'uploads/pages', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'uploads/pages/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'uploads/pages/' . $name, 98);
				$data['image'] = 'uploads/pages/' . $name;
			}
			if (isset($files['cover_image']) AND $files['cover_image']->isValid()){
				$file = $files['cover_image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'uploads/pages', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'uploads/pages/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'uploads/pages/' . $name, 98);
				$data['cover_image'] = 'uploads/pages/' . $name;
			}
			if (isset($files['mob_cover_image']) AND $files['mob_cover_image']->isValid()){
				$file = $files['mob_cover_image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'uploads/pages', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'uploads/pages/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'uploads/pages/' . $name, 98);
				$data['mob_cover_image'] = 'uploads/pages/' . $name;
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
            if(isset($data['date_from']) AND Time::createFromFormat("m/d/Y" , $data['date_from'], 'America/Los_Angeles'))
            {
                $tmp = Time::createFromFormat("m/d/Y" , $data['date_from'], 'America/Los_Angeles');
                $data['date_from'] = $tmp->toDateString('Y-m-d');
            }
            if(isset($data['date_to']) AND Time::createFromFormat("m/d/Y" , $data['date_to'], 'America/Los_Angeles'))
            {
                $tmp = Time::createFromFormat("m/d/Y" , $data['date_to'], 'America/Los_Angeles');
                $data['date_to'] = $tmp->toDateString('Y-m-d');
            }

            if($this->learn){
                add_fields('pages', $data);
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
						$file->move(ROOTPATH . 'uploads/pages', $name);
						$data['gallery'][] = array(
							'page_id' => $response['inserted_id'],
							'title' => ($title <> '') ? $title : '',
							'url' => 'uploads/pages/' . $name,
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
			}
            unset($data['gallery']);
            foreach($data as $key => $single_field){
                if(is_array($single_field)){
                    $fields = array();
                    foreach($single_field as $k => $v){
                        if(is_array($v)){
                            $v['pages_id'] = $response['inserted_id'];
                            $fields[] = $v;
                            // echo '<pre>';
                            // var_dump($v);
                        }
                    }
                    // $fields = $fields[0];
                    if($key == 'goals' AND count($fields) > 0){
                        foreach($fields as $kk => $f){
                            $response[$kk]['save_goals'] = $PagesGoalsModel->save($f);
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
                            //     $file->move(ROOTPATH . 'uploads/pages', $name);
                            //     $f['image'] = 'uploads/pages/' . $name;
                            // }
                            // if($f['image_removed'] == 1){
                            //     $f['image'] = "";
                            // }
                            $response[$kk]['save_sections'] = $PagesSectionsModel->save($f);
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
            return redirect()->to('admin/pages');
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
		return redirect()->to(site_url('admin/pages'));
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
            //     return redirect()->to('admin/pages');
            // }else{                
                return redirect()->to('admin/pages');
                // return redirect()->to('admin/pages/edit/' . $this->model->getInsertID());
            // }
		}else{
            return redirect()->to('admin/pages');
        }
    }
    public function remove_section($id = 0)
    {
        $PagesSectionsModel = model('PagesSectionsModel');

        if ($id > 0){
			$response['success'] = $PagesSectionsModel->delete($id);
		}
		return $this->respond($response);
    }
    public function remove_goal($id = 0)
    {
        $PagesGoalsModel = model('PagesGoalsModel');

        if ($id > 0){
			$response['success'] = $PagesGoalsModel->delete($id);
		}
		return $this->respond($response);
    }
}