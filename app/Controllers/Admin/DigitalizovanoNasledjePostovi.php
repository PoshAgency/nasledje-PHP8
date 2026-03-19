<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\I18n\Time;

class DigitalizovanoNasledjePostovi extends Admincontroller
{
	use ResponseTrait;

	public function __construct() {
		$this->model = model('DigitalizovanoNasledjePostoviModel');
        $this->learn = TRUE;
	}

    public function index()
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/digitalizovano_nasledje_postovi');
        }

        // $data['all_digitalizovano_nasledje_postovi'] = $this->model->all_digitalizovano_nasledje_postovi(0, session('per_page'));
        $data['all_digitalizovano_nasledje_postovi'] = $this->model->all_digitalizovano_nasledje_postovi(0, session('per_page'), NULL, "digitalizovano_nasledje_postovi.sort + 0 asc, digitalizovano_nasledje_postovi.created_at desc");
        $data['digitalizovano_nasledje_postovi_count'] = count($this->model->findAll());
        $data['sort_by'] = "Date Added";
        $data['page'] = 1;

        echo view('admin/digitalizovano_nasledje_postovi/index_view', $data);
    }

    public function page($page = 1)
    {
        $post = $this->request->getPost();
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;

        $data['all_digitalizovano_nasledje_postovi'] = $this->model->all_digitalizovano_nasledje_postovi(($page * session('per_page')) - session('per_page'), session('per_page'), NULL, "sort, digitalizovano_nasledje_postovi.updated_at desc", 1);
        $data['digitalizovano_nasledje_postovi_count'] = count($this->model->findAll());
        $data['sort_by'] = "Date Added";
        $data['page'] = $page;

        echo view('admin/digitalizovano_nasledje_postovi/index_view', $data);
    }

    public function search()
    {
        $data = $this->request->getPost();
        $data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/digitalizovano_nasledje_postovi');
        }

        $data['all_digitalizovano_nasledje_postovi'] = $this->model->all_digitalizovano_nasledje_postovi(0, 9, $data['search_term'], "sort, digitalizovano_nasledje_postovi.updated_at desc", 1);
        $data['digitalizovano_nasledje_postovi_count'] = $this->model->like('title', $data['search_term'])->countAllResults();
        $data['sort_by'] = "Date Added";
        $data['page'] = 1;

        echo view('admin/digitalizovano_nasledje_postovi/index_view', $data);
    }

    public function sort_by($type = 'digitalizovano_nasledje_postovi.title', $direction = 'desc')
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/digitalizovano_nasledje_postovi');
        }
        $teachers_model = model('TeachersModel');
		// $data = $this->request->getPost();
        $data['all_digitalizovano_nasledje_postovi'] = $this->model->all_digitalizovano_nasledje_postovi(0, session('per_page'), NULL, $type. " " . $direction, 1);
        // $data['all_digitalizovano_nasledje_postovi'] = $this->model->query("SELECT digitalizovano_nasledje_postovi.*
        //                                 FROM digitalizovano_nasledje_postovi
        //                                 WHERE digitalizovano_nasledje_postovi.deleted_at IS NULL
        //                                 ORDER BY " . $type. " " . $direction . "")->getResultArray();
        $data['digitalizovano_nasledje_postovi_count'] = count($this->model->findAll());
        $types = array(
            "digitalizovano_nasledje_postovi.created_atdesc" => "Date Added",
            "digitalizovano_nasledje_postovi.titleasc" => "Ascending",
            "digitalizovano_nasledje_postovi.titledesc" => "Descending"
        );
        $data['all_teachers'] = $teachers_model->findAll();
        $data['sort_by'] = $types[$type.$direction];
        $data['page'] = 1;
		echo view('admin/digitalizovano_nasledje_postovi/index_view', $data);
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
			digitalizovano_nasledje_postovi.*,
			IF(digitalizovano_nasledje_postovi.deleted_at IS NULL, 0, 1) as deleted
			FROM digitalizovano_nasledje_postovi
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
				digitalizovano_nasledje_postovi.id LIKE '%" . $searchValue . "%'
				OR digitalizovano_nasledje_postovi.title LIKE '%" . $searchValue . "%'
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
        $DigitalizovanoNasledjeModel = model('DigitalizovanoNasledjeModel');
        $DigitalizovanoNasledjePostoviModel = model('DigitalizovanoNasledjePostoviModel');
        $SubscribersModel = model('SubscribersModel');
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/digitalizovano_nasledje_postovi');
        }

        $data['current']  = $DigitalizovanoNasledjePostoviModel->where(['id' => $edit_id])->first();
        $data['categories']  = $DigitalizovanoNasledjeModel->findAll();
        $data['users']  = $SubscribersModel->findAll();
        $data['sections'] = (isset($data['current']['sections']) AND $data['current']['sections'] != '') ? json_decode($data['current']['sections'], TRUE) : [];
        $data['additional'] = (isset($data['current']['additional']) AND $data['current']['additional'] != '') ? json_decode($data['current']['additional'], TRUE) : [];
		$data['gallery'] = $DigitalizovanoNasledjePostoviModel->get_gallery($edit_id);

        /*
		echo '<pre>';
		var_dump($data);
		die();
		*/
		return view('admin/digitalizovano_nasledje_postovi/edit_view', $data);
    }

    public function save()
    {
        $DigitalizovanoNasledjePostoviModel = model('DigitalizovanoNasledjePostoviModel');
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
			// $files = $this->request->getFiles();
			// $response['files'] = $files;
			// if (isset($files['image']) AND $files['image']->isValid()){
			// 	$file = $files['image'];
			// 	$response['ClientExtension'] = $file->getClientExtension();
			// 	$response['guessExtension'] = $file->guessExtension();
			// 	$response['getClientMimeType'] = $file->getClientMimeType();
			// 	$response['getMimeType'] = $file->getMimeType();
			// 	$name = $file->getRandomName();
			// 	$file->move(ROOTPATH . 'uploads/digitalizovano_nasledje_postovi', $name);
			// 	// \Config\Services::image()
			// 	// 	->withFile(ROOTPATH . 'uploads/digitalizovano_nasledje_postovi/' . $name)
			// 	// 	// ->resize(1000, 562, true, 'width')
			// 	// 	->save(ROOTPATH . 'uploads/digitalizovano_nasledje_postovi/' . $name, 98);
			// 	$data['image'] = 'uploads/digitalizovano_nasledje_postovi/' . $name;
			// }
			// if (isset($files['cover_image']) AND $files['cover_image']->isValid()){
			// 	$file = $files['cover_image'];
			// 	$response['ClientExtension'] = $file->getClientExtension();
			// 	$response['guessExtension'] = $file->guessExtension();
			// 	$response['getClientMimeType'] = $file->getClientMimeType();
			// 	$response['getMimeType'] = $file->getMimeType();
			// 	$name = $file->getRandomName();
			// 	$file->move(ROOTPATH . 'uploads/digitalizovano_nasledje_postovi', $name);
			// 	// \Config\Services::image()
			// 	// 	->withFile(ROOTPATH . 'uploads/digitalizovano_nasledje_postovi/' . $name)
			// 	// 	// ->resize(1000, 562, true, 'width')
			// 	// 	->save(ROOTPATH . 'uploads/digitalizovano_nasledje_postovi/' . $name, 98);
			// 	$data['cover_image'] = 'uploads/digitalizovano_nasledje_postovi/' . $name;
			// }
			// if (isset($files['mob_cover_image']) AND $files['mob_cover_image']->isValid()){
			// 	$file = $files['mob_cover_image'];
			// 	$response['ClientExtension'] = $file->getClientExtension();
			// 	$response['guessExtension'] = $file->guessExtension();
			// 	$response['getClientMimeType'] = $file->getClientMimeType();
			// 	$response['getMimeType'] = $file->getMimeType();
			// 	$name = $file->getRandomName();
			// 	$file->move(ROOTPATH . 'uploads/digitalizovano_nasledje_postovi', $name);
			// 	// \Config\Services::image()
			// 	// 	->withFile(ROOTPATH . 'uploads/digitalizovano_nasledje_postovi/' . $name)
			// 	// 	// ->resize(1000, 562, true, 'width')
			// 	// 	->save(ROOTPATH . 'uploads/digitalizovano_nasledje_postovi/' . $name, 98);
			// 	$data['mob_cover_image'] = 'uploads/digitalizovano_nasledje_postovi/' . $name;
			// }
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
            // if(isset($data['date_to']) AND Time::createFromFormat("m/d/Y" , $data['date_to'], 'America/Los_Angeles'))
            // {
            //     $tmp = Time::createFromFormat("m/d/Y" , $data['date_to'], 'America/Los_Angeles');
            //     $data['date_to'] = $tmp->toDateString('Y-m-d');
            // }

            if($this->learn){
                add_fields('digitalizovano_nasledje_postovi', $data);
            }

            if($data['id'] == 0){
                $response['success'] = $this->model->insert($data);
                if($response['success']){
                    $response['message'] = 'Data successfully saved';
                }else{
                    $response['message'] = 'Error while saving data';
                }
            }else{
                $response['success'] = $this->model->update($data['id'], $data);
                if($response['success']){
                    $response['message'] = 'Data successfully updated';
                }else{
                    $response['message'] = 'Error while updating data';
                }
            }
			$response['inserted_id'] = $data['id'] > 0 ? $data['id'] : $this->model->getInsertID();

			if (isset($data['image_title']) AND count($data['image_title']) > 0){
				$data['gallery'] = array();
				foreach ($data['image_title'] as $key => $title) {
					$url = '';

					// Check if image_url contains a base64 data URL (new upload)
					if(isset($data['image_url'][$key]) AND $data['image_url'][$key] <> ''){
						$imageData = $data['image_url'][$key];

						// Check if it's a base64 data URL
						if (strpos($imageData, 'data:image') === 0) {
							// Extract the base64 data
							list($type, $imageData) = explode(';', $imageData);
							list(, $imageData) = explode(',', $imageData);
							$imageData = base64_decode($imageData);

							// Get image extension from mime type
							$extension = 'jpg'; // default
							if (strpos($type, 'png') !== false) {
								$extension = 'png';
							} elseif (strpos($type, 'gif') !== false) {
								$extension = 'gif';
							} elseif (strpos($type, 'webp') !== false) {
								$extension = 'webp';
							}

							// Generate unique filename
							$name = 'gal_' . uniqid() . '_' . time() . '.' . $extension;

							// Save the file
							$uploadPath = ROOTPATH . 'uploads/digitalizovano_nasledje_postovi/';
							if (!is_dir($uploadPath)) {
								mkdir($uploadPath, 0755, true);
							}
							file_put_contents($uploadPath . $name, $imageData);

							$url = 'uploads/digitalizovano_nasledje_postovi/' . $name;
						} else {
							// It's an existing file path
							$url = $data['image_url'][$key];
						}
					}

					// Only add to gallery if we have a URL
					if($url <> ''){
						$data['gallery'][] = array(
							'page_id' => $response['inserted_id'],
							'title' => ($title <> '') ? $title : '',
							'url' => $url,
							'sort' => isset($data['image_sort'][$key]) ? $data['image_sort'][$key] : $key,
						);
					}

                    unset($data['image_url'][$key]);
                    unset($data['image_file'][$key]);
                    unset($data['image_sort'][$key]);
                    unset($data['image_title'][$key]);
				}
				$response['ins_gal'] = $DigitalizovanoNasledjePostoviModel->add_gallery($response['inserted_id'], $data['gallery']);
			}
            unset($data['gallery']);
            // foreach($data as $key => $single_field){
            //     if(is_array($single_field)){
            //         $fields = array();
            //         foreach($single_field as $k => $v){
            //             if(is_array($v)){
            //                 $v['digitalizovano_nasledje_postovi_id'] = $response['inserted_id'];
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
            return redirect()->to('admin/digitalizovano_nasledje_postovi');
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
		return redirect()->to(site_url('admin/digitalizovano_nasledje_postovi'));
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
            //     return redirect()->to('admin/digitalizovano_nasledje_postovi');
            // }else{                
                return redirect()->to('admin/digitalizovano_nasledje_postovi');
                // return redirect()->to('admin/digitalizovano_nasledje_postovi/edit/' . $this->model->getInsertID());
            // }
		}else{
            return redirect()->to('admin/digitalizovano_nasledje_postovi');
        }
    }
    public function remove_section($id = 0)
    {
        $digitalizovano_nasledje_postoviSectionsModel = model('digitalizovano_nasledje_postoviSectionsModel');

        if ($id > 0){
			$response['success'] = $digitalizovano_nasledje_postoviSectionsModel->delete($id);
		}
		return $this->respond($response);
    }
    public function remove_goal($id = 0)
    {
        $digitalizovano_nasledje_postoviGoalsModel = model('digitalizovano_nasledje_postoviGoalsModel');

        if ($id > 0){
			$response['success'] = $digitalizovano_nasledje_postoviGoalsModel->delete($id);
		}
		return $this->respond($response);
    }
}