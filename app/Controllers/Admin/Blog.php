<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\I18n\Time;

class Blog extends Admincontroller
{
	use ResponseTrait;

	public function __construct() {
		$this->model = model('BlogModel');
        $this->learn = TRUE;
	}

    public function index()
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        // $BlogCategoriesModel = model('BlogCategoriesModel');
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/pages');
        }

        // $data['all_posts'] = $this->model->all_posts(0, session('per_page'));
        $data['all_posts'] = $this->model->all_posts(0, session('per_page'), NULL, "blog.created_at desc");
        // $data['categories'] = $BlogCategoriesModel->findAll();
        $data['blog_count'] = count($this->model->where(['language' => ''])->findAll());
        $data['sort_by'] = "Date Added";
        $data['page'] = 1;

        echo view('admin/blog/index_view', $data);
    }

    public function page($page = 1)
    {
        $post = $this->request->getPost();
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;

        $data['all_posts'] = $this->model->all_posts(($page * session('per_page')) - session('per_page'), session('per_page'), NULL, "blog.created_at desc", 1);
        $data['blog_count'] = count($this->model->where(['language' => ''])->findAll());
        $data['sort_by'] = "Date Added";
        $data['page'] = $page;

        echo view('admin/blog/index_view', $data);
    }

    public function search()
    {
        $data = $this->request->getPost();
        $data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/pages');
        }

        $data['all_posts'] = $this->model->all_posts(0, 9, $data['search_term'], "sort, blog.created_at desc", 1);
        $data['blog_count'] = $this->model->where(['language' => ''])->like('title', $data['search_term'])->countAllResults();
        $data['sort_by'] = "Date Added";
        $data['page'] = 1;

        echo view('admin/blog/index_view', $data);
    }

    public function sort_by($type = 'blog.title', $direction = 'desc')
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/pages');
        }
        $teachers_model = model('TeachersModel');
		// $data = $this->request->getPost();
        $data['all_posts'] = $this->model->all_posts(0, session('per_page'), NULL, $type. " " . $direction, 1);
        // $data['all_posts'] = $this->model->query("SELECT blog.*
        //                                 FROM blog
        //                                 WHERE blog.deleted_at IS NULL
        //                                 ORDER BY " . $type. " " . $direction . "")->getResultArray();
        $data['blog_count'] = count($this->model->where(['language' => ''])->findAll());
        $types = array(
            "blog.datedesc" => "Date Added",
            "blog.titleasc" => "Ascending",
            "blog.titledesc" => "Descending"
        );
        $data['all_teachers'] = $teachers_model->findAll();
        $data['sort_by'] = $types[$type.$direction];
        $data['page'] = 1;
		echo view('admin/blog/index_view', $data);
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
			blog.*,
			IF(blog.deleted_at IS NULL, 0, 1) as deleted
			FROM blog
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
				blog.id LIKE '%" . $searchValue . "%'
				OR blog.title LIKE '%" . $searchValue . "%'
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
        $BlogCategoriesModel = model('BlogCategoriesModel');
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/pages');
        }

        $data['current']  = $this->model->current_admin($edit_id);
        $data['categories'] = $BlogCategoriesModel->findAll();
        // $data['categories'] = $this->model->query("SELECT * FROM blog_categories")->getResultArray();
        // $data['goals'] = $this->model->query("SELECT * FROM blog_goals WHERE blog_id = " .  $edit_id . "")->getResultArray();
        if(isset($data['current']['gallery']) AND $data['current']['gallery'] != ''){
            $data['gallery'] = json_decode($data['current']['gallery'], true);
        }else{
            $data['gallery'] = $this->model->get_gallery($edit_id);
        }

		// $data['gallery2'] = $this->model->get_gallery2($edit_id);
		// $data['gallery3'] = $this->model->get_gallery3($edit_id);

        /*
		echo '<pre>';
		var_dump($data);
		die();
		*/
		return view('admin/blog/edit_view', $data);
    }

    public function save()
    {
        $BlogsectionsModel = model('BlogSectionsModel');
        $BloggoalsModel = model('BlogGoalsModel');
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
				$file->move(ROOTPATH . 'uploads/blog', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'uploads/blog/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'uploads/blog/' . $name, 98);
				$data['image'] = 'uploads/blog/' . $name;
			}
			if (isset($files['cover_image']) AND $files['cover_image']->isValid()){
				$file = $files['cover_image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'uploads/blog', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'uploads/blog/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'uploads/blog/' . $name, 98);
				$data['cover_image'] = 'uploads/blog/' . $name;
			}
			if (isset($files['mob_cover_image']) AND $files['mob_cover_image']->isValid()){
				$file = $files['mob_cover_image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'uploads/blog', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'uploads/blog/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'uploads/blog/' . $name, 98);
				$data['mob_cover_image'] = 'uploads/blog/' . $name;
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
            // if(isset($data['date_from']) AND Time::createFromFormat("m/d/Y" , $data['date_from'], 'America/Los_Angeles'))
            // {
            //     $tmp = Time::createFromFormat("m/d/Y" , $data['date_from'], 'America/Los_Angeles');
            //     $data['date_from'] = $tmp->toDateString('Y-m-d');
            // }
            if(isset($data['published']) AND $data['published'] != '' AND Time::createFromFormat("m/d/Y" , $data['published'], 'America/Los_Angeles'))
            {
                $tmp = Time::createFromFormat("m/d/Y" , $data['published'], 'America/Los_Angeles');
                $data['published'] = $tmp->toDateString('Y-m-d H:i:s');
            }

            if($this->learn){
                add_fields('blog', $data);
            }

            if($data['id'] == 0){
                $response['success'] = $this->model->insert($data);
            }else{
                $response['success'] = $this->model->update($data['id'], $data);
            }

			$response['inserted_id'] = $data['id'] > 0 ? $data['id'] : $this->model->getInsertID();

			if (isset($files['image_file']) AND count($files['image_file']) > 0){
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
						$file->move(ROOTPATH . 'uploads/blog', $name);
						$data['gallery'][] = array(
							'page_id' => $response['inserted_id'],
							'title' => ($title <> '') ? $title : '',
							'url' => 'uploads/blog/' . $name,
						);
					}else if(isset($data['image_url'][$key]) AND $data['image_url'][$key] <> ''){
						$data['gallery'][] = array(
							'page_id' => $response['inserted_id'],
							'title' => ($title <> '') ? $title : '',
							'url' => $data['image_url'][$key],
						);
					}
				}
				$response['ins_gal'] = $this->model->add_gallery($response['inserted_id'], $data['gallery']);
			}
            unset($data['gallery']);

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
		if (count($sorting) > 0) {
			foreach ($sorting as $key => $single) {
				$this->model->save($single);
			}
		}
		$result['success'] = TRUE;

		return $this->respond($result);
    }

    public function add_category()
    {
        $BlogCategoriesModel = model('BlogCategoriesModel');
		$validation =  \Config\Services::validation();
		$rules = $BlogCategoriesModel->validationRules;
        $data = $this->request->getPost();

		$validation->reset();
		$validation->setRules($rules);
		if (!$validation->run($data)){
			// handle validation errors
			$response['message'] = implode('</br>', $validation->getErrors());
            $response['json'] = $validation->getErrors();
		}else{
            $response['success'] = $BlogCategoriesModel->save($data);
            $response['id'] = $BlogCategoriesModel->getInsertID();
            $response['title'] = $data['title'];
        }
		return $this->respond($response);
    }

    public function remove_category()
    {
        $BlogCategoriesModel = model('BlogCategoriesModel');
        $data = $this->request->getPost();

        $response['success'] = $BlogCategoriesModel->delete($data['id']);

        return $this->respond($response);
    }

    public function pinpost($id = NULL)
    {
        $response['success'] = FALSE;
        if($id != NULL){
            $current = $this->model->current_admin($id);
            if($current['pinned'] == 1){
                $response['pinned'] = 0;
                $response['success'] = $this->model->save(['id' => $id, 'pinned' => 0]);
            }else{
                $response['pinned'] = 1;
                $response['success'] = $this->model->save(['id' => $id, 'pinned' => 1]);
            }
        }

        return $this->respond($response);
    }

    public function delete_record($record_id = 0, $ajax = FALSE)
    {
		if ($record_id > 0)
		{
			$response['success'] = $this->model->delete($record_id);
		}
		return redirect()->to(site_url('admin/blog'));
    }
    public function remove_section($id = 0)
    {
        $BlogSectionsModel = model('BlogSectionsModel');

        if ($id > 0){
			$response['success'] = $BlogSectionsModel->delete($id);
		}
		return $this->respond($response);
    }
}