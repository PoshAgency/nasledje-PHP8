<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\I18n\Time;

class DigitalizovanoNasledje extends Admincontroller
{
	use ResponseTrait;

	public function __construct() {
		$this->model = model('DigitalizovanoNasledjeModel');
        $this->learn = TRUE;
	}

    public function index()
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/digitalizovano_nasledje');
        }

        // $data['all_digitalizovano_nasledje'] = $this->model->all_digitalizovano_nasledje(0, session('per_page'));
        $data['all_digitalizovano_nasledje'] = $this->model->all_digitalizovano_nasledje(0, session('per_page'), NULL, "sort + 0 asc, digitalizovano_nasledje.created_at desc");
        $data['digitalizovano_nasledje_count'] = count($this->model->findAll());
        $data['sort_by'] = "Date Added";
        $data['page'] = 1;

        echo view('admin/digitalizovano_nasledje/index_view', $data);
    }

    public function page($page = 1)
    {
        $post = $this->request->getPost();
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;

        $data['all_digitalizovano_nasledje'] = $this->model->all_digitalizovano_nasledje(($page * session('per_page')) - session('per_page'), session('per_page'), NULL, "digitalizovano_nasledje.updated_at desc", 1);
        $data['digitalizovano_nasledje_count'] = count($this->model->findAll());
        $data['sort_by'] = "Date Added";
        $data['page'] = $page;

        echo view('admin/digitalizovano_nasledje/index_view', $data);
    }

    public function search()
    {
        $data = $this->request->getPost();
        $data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/digitalizovano_nasledje');
        }

        $data['all_digitalizovano_nasledje'] = $this->model->all_digitalizovano_nasledje(0, 9, $data['search_term'], "sort, digitalizovano_nasledje.updated_at desc", 1);
        $data['digitalizovano_nasledje_count'] = $this->model->like('title', $data['search_term'])->countAllResults();
        $data['sort_by'] = "Date Added";
        $data['page'] = 1;

        echo view('admin/digitalizovano_nasledje/index_view', $data);
    }

    public function sort_by($type = 'digitalizovano_nasledje.title', $direction = 'desc')
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/digitalizovano_nasledje');
        }
        $teachers_model = model('TeachersModel');
		// $data = $this->request->getPost();
        $data['all_digitalizovano_nasledje'] = $this->model->all_digitalizovano_nasledje(0, session('per_page'), NULL, $type. " " . $direction, 1);
        // $data['all_digitalizovano_nasledje'] = $this->model->query("SELECT digitalizovano_nasledje.*
        //                                 FROM digitalizovano_nasledje
        //                                 WHERE digitalizovano_nasledje.deleted_at IS NULL
        //                                 ORDER BY " . $type. " " . $direction . "")->getResultArray();
        $data['digitalizovano_nasledje_count'] = count($this->model->findAll());
        $types = array(
            "digitalizovano_nasledje.created_atdesc" => "Date Added",
            "digitalizovano_nasledje.titleasc" => "Ascending",
            "digitalizovano_nasledje.titledesc" => "Descending"
        );
        $data['all_teachers'] = $teachers_model->findAll();
        $data['sort_by'] = $types[$type.$direction];
        $data['page'] = 1;
		echo view('admin/digitalizovano_nasledje/index_view', $data);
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
			digitalizovano_nasledje.*,
			IF(digitalizovano_nasledje.deleted_at IS NULL, 0, 1) as deleted
			FROM digitalizovano_nasledje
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
				digitalizovano_nasledje.id LIKE '%" . $searchValue . "%'
				OR digitalizovano_nasledje.title LIKE '%" . $searchValue . "%'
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
        $DigitalizovanoNasledjeAuthorsModel = model('DigitalizovanoNasledjeAuthorsModel');
        $SubscribersModel = model('SubscribersModel');
        $TagsModel = model('TagsModel');
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/digitalizovano_nasledje');
        }

        $data['current']  = $this->model->where(['id' => $edit_id])->first();
        // $data['authors']  = $DigitalizovanoNasledjeAuthorsModel->findAll();
        $data['users']  = $SubscribersModel->findAll();
        $data['sections'] = (isset($data['current']['sections']) AND $data['current']['sections'] != '') ? json_decode($data['current']['sections'], TRUE) : [];
        $data['additional'] = (isset($data['current']['additional']) AND $data['current']['additional'] != '') ? json_decode($data['current']['additional'], TRUE) : [];
		$data['gallery'] = $this->model->get_gallery($edit_id);

        // Get tags for this item
        $data['current_tags'] = $TagsModel->get_tags_for_item($edit_id);

        // Get all available tags for dropdown
        $data['all_tags'] = $TagsModel->get_all_unique_tags();

        /*
		echo '<pre>';
		var_dump($data);
		die();
		*/
		return view('admin/digitalizovano_nasledje/edit_view', $data);
    }

    public function save()
    {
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
				$file->move(ROOTPATH . 'uploads/digitalizovano_nasledje', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'uploads/digitalizovano_nasledje/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'uploads/digitalizovano_nasledje/' . $name, 98);
				$data['image'] = 'uploads/digitalizovano_nasledje/' . $name;
			}
			if (isset($files['cover_image']) AND $files['cover_image']->isValid()){
				$file = $files['cover_image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'uploads/digitalizovano_nasledje', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'uploads/digitalizovano_nasledje/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'uploads/digitalizovano_nasledje/' . $name, 98);
				$data['cover_image'] = 'uploads/digitalizovano_nasledje/' . $name;
			}
			if (isset($files['mob_cover_image']) AND $files['mob_cover_image']->isValid()){
				$file = $files['mob_cover_image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'uploads/digitalizovano_nasledje', $name);
				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'uploads/digitalizovano_nasledje/' . $name)
				// 	// ->resize(1000, 562, true, 'width')
				// 	->save(ROOTPATH . 'uploads/digitalizovano_nasledje/' . $name, 98);
				$data['mob_cover_image'] = 'uploads/digitalizovano_nasledje/' . $name;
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
                add_fields('digitalizovano_nasledje', $data);
            }

            if($data['id'] == 0){
                $response['success'] = $this->model->insert($data);
            }else{
                $response['success'] = $this->model->update($data['id'], $data);
            }
			$response['inserted_id'] = $data['id'] > 0 ? $data['id'] : $this->model->getInsertID();

            // Handle tags
            if(isset($data['tags']) && is_array($data['tags'])){
                $TagsModel = model('TagsModel');
                $TagsModel->add_tags_to_item($response['inserted_id'], $data['tags']);
            }

			if (isset($data['image_title']) AND count($data['image_title']) > 0){
				$data['gallery'] = array();
				foreach ($data['image_title'] as $key => $title) {
					// $image = $files['image_file'][$key];
					// if ($image->isValid()){
					// 	$file = $image;
					// 	$response['ClientExtension'] = $file->getClientExtension();
					// 	$response['guessExtension'] = $file->guessExtension();
					// 	$response['getClientMimeType'] = $file->getClientMimeType();
					// 	$response['getMimeType'] = $file->getMimeType();
					// 	$name = 'gal_' . $file->getRandomName();
					// 	$file->move(ROOTPATH . 'uploads/digitalizovano_nasledje', $name);
					// 	$data['gallery'][] = array(
					// 		'page_id' => $response['inserted_id'],
					// 		'title' => ($title <> '') ? $title : '',
					// 		'url' => 'uploads/digitalizovano_nasledje/' . $name,
					// 		'sort' => $data['image_sort'][$key],
					// 	);
					// }else if(isset($data['image_url'][$key]) AND $data['image_url'][$key] <> ''){
						$data['gallery'][] = array(
							'page_id' => $response['inserted_id'],
							'title' => ($title <> '') ? $title : '',
							'url' => $data['image_url'][$key],
							'sort' => $data['image_sort'][$key],
						);
                        unset($data['image_url'][$key]);
                        unset($data['image_file'][$key]);
                        unset($data['image_sort'][$key]);
                        unset($data['image_title'][$key]);
					// }
				}
				$response['ins_gal'] = $this->model->add_gallery($response['inserted_id'], $data['gallery']);
			}
            unset($data['gallery']);
            // foreach($data as $key => $single_field){
            //     if(is_array($single_field)){
            //         $fields = array();
            //         foreach($single_field as $k => $v){
            //             if(is_array($v)){
            //                 $v['digitalizovano_nasledje_id'] = $response['inserted_id'];
            //                 $fields[] = $v;
            //                 // echo '<pre>';
            //                 // var_dump($v);
            //             }
            //         }
            //     }
            // }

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
            return redirect()->to('admin/digitalizovano_nasledje');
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
		return redirect()->to(site_url('admin/digitalizovano_nasledje'));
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
            //     return redirect()->to('admin/digitalizovano_nasledje');
            // }else{                
                return redirect()->to('admin/digitalizovano_nasledje');
                // return redirect()->to('admin/digitalizovano_nasledje/edit/' . $this->model->getInsertID());
            // }
		}else{
            return redirect()->to('admin/digitalizovano_nasledje');
        }
    }
    public function remove_section($id = 0)
    {
        $digitalizovano_nasledjeSectionsModel = model('digitalizovano_nasledjeSectionsModel');

        if ($id > 0){
			$response['success'] = $digitalizovano_nasledjeSectionsModel->delete($id);
		}
		return $this->respond($response);
    }
    public function remove_goal($id = 0)
    {
        $digitalizovano_nasledjeGoalsModel = model('digitalizovano_nasledjeGoalsModel');

        if ($id > 0){
			$response['success'] = $digitalizovano_nasledjeGoalsModel->delete($id);
		}
		return $this->respond($response);
    }

    /**
     * AJAX: Get all available tags
     */
    public function get_all_tags()
    {
        $TagsModel = model('TagsModel');
        $response = [
            'success' => true,
            'tags' => $TagsModel->get_all_unique_tags()
        ];
        return $this->respond($response);
    }

    /**
     * AJAX: Get tags for a specific item
     */
    public function get_item_tags($item_id = 0)
    {
        $TagsModel = model('TagsModel');
        $response = [
            'success' => true,
            'tags' => $TagsModel->get_tags_for_item($item_id)
        ];
        return $this->respond($response);
    }

    /**
     * AJAX: Add a tag to an item
     */
    public function add_tag()
    {
        $data = $this->request->getPost();
        $TagsModel = model('TagsModel');

        $item_id = $data['item_id'] ?? 0;
        $tag_title = trim($data['tag_title'] ?? '');

        if ($item_id > 0 && !empty($tag_title)) {
            // Get existing tags
            $existing_tags = $TagsModel->get_tags_for_item($item_id);
            $existing_tag_titles = array_column($existing_tags, 'title');

            // Add new tag if it doesn't exist
            if (!in_array($tag_title, $existing_tag_titles)) {
                $existing_tag_titles[] = $tag_title;
                $TagsModel->add_tags_to_item($item_id, $existing_tag_titles);

                $response = [
                    'success' => true,
                    'message' => 'Tag added successfully',
                    'tags' => $TagsModel->get_tags_for_item($item_id)
                ];
            } else {
                $response = [
                    'success' => false,
                    'message' => 'Tag already exists'
                ];
            }
        } else {
            $response = [
                'success' => false,
                'message' => 'Invalid data'
            ];
        }

        return $this->respond($response);
    }

    /**
     * AJAX: Remove a tag from an item
     */
    public function remove_tag()
    {
        $data = $this->request->getPost();
        $TagsModel = model('TagsModel');

        $item_id = $data['item_id'] ?? 0;
        $tag_title = trim($data['tag_title'] ?? '');

        if ($item_id > 0 && !empty($tag_title)) {
            $success = $TagsModel->remove_tag_from_item($item_id, $tag_title);

            $response = [
                'success' => $success,
                'message' => $success ? 'Tag removed successfully' : 'Failed to remove tag',
                'tags' => $TagsModel->get_tags_for_item($item_id)
            ];
        } else {
            $response = [
                'success' => false,
                'message' => 'Invalid data'
            ];
        }

        return $this->respond($response);
    }

    /**
     * AJAX: Delete a tag completely (admin only)
     */
    public function delete_tag($tag_id = 0)
    {
        $TagsModel = model('TagsModel');

        if ($tag_id > 0) {
            $response = [
                'success' => $TagsModel->delete($tag_id),
                'message' => 'Tag deleted successfully'
            ];
        } else {
            $response = [
                'success' => false,
                'message' => 'Invalid tag ID'
            ];
        }

        return $this->respond($response);
    }
}