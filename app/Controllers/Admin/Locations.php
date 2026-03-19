<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\I18n\Time;

class Locations extends Admincontroller
{
	use ResponseTrait;

	public function __construct() {
		parent::__construct();
		$this->model = model('LocationsModel');
        $this->learn = TRUE;
	}

    public function index()
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/locations');
        }

        // $data['all_locations'] = $this->model->all_locations(0, session('per_page'));
        $data['all_locations'] = $this->model->all_locations(0, session('per_page'), NULL, "sort, locations.created_at desc");
        $data['locations_count'] = count($this->model->all_locations());
        $data['sort_by'] = "Date Added";
        $data['page'] = 1;

        echo view('admin/locations/index_view', $data);
    }

    public function page($page = 1)
    {
        $post = $this->request->getPost();
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;

        $data['all_locations'] = $this->model->all_locations(($page * session('per_page')) - session('per_page'), session('per_page'), NULL, "sort, locations.updated_at desc");
        $data['locations_count'] = count($this->model->all_locations());
        $data['sort_by'] = "Date Added";
        $data['page'] = $page;

        echo view('admin/locations/index_view', $data);
    }

    public function search()
    {
        $data = $this->request->getPost();
        $data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/locations');
        }

        $data['all_locations'] = $this->model->all_locations(0, 9, $data['search_term'], "sort, locations.updated_at desc");
        $data['locations_count'] = $this->model->like('title', $data['search_term'])->countAllResults();
        $data['sort_by'] = "Date Added";
        $data['page'] = 1;

        echo view('admin/locations/index_view', $data);
    }

    public function sort_by($type = 'locations.title', $direction = 'desc')
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/locations');
        }
        $teachers_model = model('TeachersModel');
		// $data = $this->request->getPost();
        $data['all_locations'] = $this->model->all_locations(0, session('per_page'), NULL, $type. " " . $direction);
        // $data['all_locations'] = $this->model->query("SELECT locations.*
        //                                 FROM locations
        //                                 WHERE locations.deleted_at IS NULL
        //                                 ORDER BY " . $type. " " . $direction . "")->getResultArray();
        $data['locations_count'] = count($this->model->all_locations());
        $types = array(
            "locations.created_atdesc" => "Date Added",
            "locations.titleasc" => "Ascending",
            "locations.titledesc" => "Descending"
        );
        $data['all_teachers'] = $teachers_model->findAll();
        $data['sort_by'] = $types[$type.$direction];
        $data['page'] = 1;
		echo view('admin/locations/index_view', $data);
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
			locations.*,
			IF(locations.deleted_at IS NULL, 0, 1) as deleted
			FROM locations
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
				locations.id LIKE '%" . $searchValue . "%'
				OR locations.title LIKE '%" . $searchValue . "%'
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
        // $LocationsCategoriesModel = model('LocationsCategoriesModel');
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        if(isset($data['logged_user']) AND $data['logged_user']['super_admin'] != 1){
            return redirect()->to('admin/locations');
        }

        $data['current']  = $this->model->where(['id' => $edit_id])->first();
        // $data['categories'] = $LocationsCategoriesModel->findAll();
        // $data['sections'] = $this->model->query("SELECT * FROM locations_sections WHERE locations_id = " .  $edit_id . " ORDER BY sort asc")->getResultArray();
        // $data['goals'] = $this->model->query("SELECT * FROM locations_goals WHERE locations_id = " .  $edit_id . "")->getResultArray();
		// $data['gallery'] = $this->model->get_gallery($edit_id);

        /*
		echo '<pre>';
		var_dump($data);
		die();
		*/
		return view('admin/locations/edit_view', $data);
    }
    public function duplicate($id = 0)
    {
        $LocationsModel = model('LocationsModel');

        $new_id = "";
        if($id != 0){
            $current = $this->model->where(['id' => $id])->first();
            // DUPLICATE JET
            if(!empty($current)){
                $new_location_data = $current;
                unset($new_location_data['id']);
                $new_location_data['title'] = "DUPLICATED - " . $current['title'];
                $new_location_data['slug'] = $current['slug'] . '-duplicate';

                $new_locations_save = $this->model->save($new_location_data);
                $new_locations_id = $this->model->getInsertID();
            }
        }
        return redirect()->to('admin/locations/edit/' . $new_locations_id);

    }

    public function save()
    {
        $LocationsSectionsModel = model('LocationsSectionsModel');
        $LocationsGoalsModel = model('LocationsGoalsModel');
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

            if(isset($data['created_at']) AND Time::createFromFormat("m/d/Y" , $data['created_at'], 'America/Los_Angeles'))
            {
                $tmp = Time::createFromFormat("m/d/Y" , $data['created_at'], 'America/Los_Angeles');
                $data['created_at'] = $tmp->toDateString('Y-m-d H:i:s');
            }
            if($this->learn){
                add_fields('locations', $data);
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
						$file->move(ROOTPATH . 'uploads/locations', $name);
						$data['gallery'][] = array(
							'page_id' => $response['inserted_id'],
							'title' => ($title <> '') ? $title : '',
							'url' => 'uploads/locations/' . $name,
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
                            $v['locations_id'] = $response['inserted_id'];
                            $fields[] = $v;
                            // echo '<pre>';
                            // var_dump($v);
                        }
                    }
                    // $fields = $fields[0];
                    if($key == 'goals' AND count($fields) > 0){
                        foreach($fields as $kk => $f){
                            $response[$kk]['save_goals'] = $LocationsGoalsModel->save($f);
                        }
                    }
                    // if($key == 'sections' AND count($fields) > 0){
                    //     foreach($fields as $kk => $f){
                    //         $sect_image = $files['sections'][$kk+1]['image'];
                    //         if ($sect_image->isValid()){
                    //             $file = $sect_image;
                    //             $response['ClientExtension'] = $file->getClientExtension();
                    //             $response['guessExtension'] = $file->guessExtension();
                    //             $response['getClientMimeType'] = $file->getClientMimeType();
                    //             $response['getMimeType'] = $file->getMimeType();
                    //             $name = 'sect_' . $file->getRandomName();
                    //             $file->move(ROOTPATH . 'uploads/locations', $name);
                    //             $f['image'] = 'uploads/locations/' . $name;
                    //         }
                    //         if($f['image_removed'] == 1){
                    //             $f['image'] = "";
                    //         }
                    //         $response['sections'][$kk]['save_sections'] = $LocationsSectionsModel->save($f);
                    //         $response['sections'][$kk]['save_sections_id'] = $f['id'] > 0 ? (int)$f['id'] : $LocationsSectionsModel->getInsertID();
                    //     }
                    // }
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
            return redirect()->to('admin/locations');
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

    // public function add_category()
    // {
        // $LocationsCategoriesModel = model('LocationsCategoriesModel');
		// $validation =  \Config\Services::validation();
		// $rules = $LocationsCategoriesModel->validationRules;
        // $data = $this->request->getPost();

		// $validation->reset();
		// $validation->setRules($rules);
		// if (!$validation->run($data)){
		// 	// handle validation errors
		// 	$response['message'] = implode('</br>', $validation->getErrors());
        //     $response['json'] = $validation->getErrors();
		// }else{
            // $response['success'] = $LocationsCategoriesModel->save($data);
            // $response['id'] = $LocationsCategoriesModel->getInsertID();
    //         $response['title'] = $data['title'];
    //     }
	// 	return $this->respond($response);
    // }

    // public function remove_category()
    // {
        // $LocationsCategoriesModel = model('LocationsCategoriesModel');
        // $data = $this->request->getPost();

        // $response['success'] = $LocationsCategoriesModel->delete($data['id']);

    //     return $this->respond($response);
    // }

    public function delete_record($record_id = 0, $ajax = FALSE)
    {
		if ($record_id > 0)
		{
			$response['success'] = $this->model->delete($record_id);
		}
		return redirect()->to(site_url('admin/locations'));
    }
    public function remove_section($id = 0)
    {
        $LocationsSectionsModel = model('LocationsSectionsModel');

        if ($id > 0){
			$response['success'] = $LocationsSectionsModel->delete($id);
		}
		return $this->respond($response);
    }
    public function remove_goal($id = 0)
    {
        $LocationsGoalsModel = model('LocationsGoalsModel');

        if ($id > 0){
			$response['success'] = $LocationsGoalsModel->delete($id);
		}
		return $this->respond($response);
    }
    public function csv_upload(){
        $data = $this->request->getPost();
        $files = $this->request->getFiles();

        // "title","address","phone","maps_url","currencies","slanje_novca","platni_promet","intra"

        $response['files'] = $files;
        // AND $files['image']->isValid()
        if (isset($files['csv_file'])){
            $csv = $_FILES['csv_file']['tmp_name'];
            $handle = fopen($csv,"r");
            $c=0;
            $cc=0;
            while (($row = fgetcsv($handle, 10000, ",")) != FALSE)
            {
                $c++;
                //row should have same structure as database
                // $add = $this->model->add($row);
                if($c > 1){
                    $all_locations['data'][] = $row;
                }
            }

            if(isset($all_locations['data']) AND is_array($all_locations['data']) AND count($all_locations['data']) > 0){
                $db      = \Config\Database::connect();
                $builder = $db->table('locations');
                $builder->emptyTable();
        
                foreach($all_locations['data'] as $key => $single){
                    // echo '<pre>';
                    // print_r($single);
                    // die();
                    
                    $cc++;
                    $lat = isset($single[11]) ? $single[11] : '';
                    $lng = isset($single[12]) ? $single[12] : '';
                    if($lat != '' AND $lng != ''){
                        $new_map_url = "https://www.google.com/maps/search/?api=1&query=$lat,$lng";
                    }else{
                        $new_map_url = '';
                    }
                    if(isset($single) AND is_array($single)){
                        $exists = $this->model->query("SELECT * FROM locations WHERE LOWER(title) LIKE '%" . (isset($single[0]) ? TRIM(strtolower($single[0])) : '') . "%' AND LOWER(address) LIKE '%" . (isset($single[1]) ? TRIM(strtolower(($single[1]))) : '') . "%'")->getRowArray();

                        $new_locations = [                            
                            "title" => isset($single[0]) ? str_replace(' ', '&nbsp;', $single[0]) : 'Lokacija ' . $cc,
                            "slug" => isset($single[0]) ? slugify($single[0]) : '',
                            "status" => 0,
                            "created_at" => date("Y-m-d H:i:s"),
                            "address" => isset($single[1]) ? $single[1] : '',
                            "phone" => isset($single[2]) ? $single[2] : '',
                            "maps_url" => (isset($single[3]) AND $single[3] != '') ? $single[3] : ($new_map_url != '' ? $new_map_url : ''),
                            "currencies" => isset($single[4]) ? $single[4] : '',
                            "slanje_novca" => isset($single[5]) ? $single[5] : '',
                            "platni_promet" => isset($single[6]) ? $single[6] : '',
                            "intra" => isset($single[7]) ? $single[7] : '',
                            "radno_vreme_radnim_danima" => isset($single[8]) ? $single[8] : '',
                            "radno_vreme_subotom" => isset($single[9]) ? $single[9] : '',
                            "radno_vreme_nedeljom" => isset($single[10]) ? $single[10] : '',
                        ];
                        // if(isset($exists)){
                            // echo '<pre>';
                            // echo "SELECT * FROM locations WHERE LOWER(title) LIKE '%" . (isset($single[0]) ? TRIM(strtolower($single[0])) : '') . "%' AND LOWER(address) LIKE '%" . (isset($single[1]) ? TRIM(strtolower(($single[1]))) : '') . "%'";
                            // echo '<br>';
                            // print_r($exists);
                            // echo '<br>';
                            // echo '<br>';
                            // echo '<br>';
                            // print_r($new_locations);
                            // die();
                            
                            $new_locations["id"] = isset($exists['id']) ? $exists['id'] : '';
                            $response['row_save'][] = $this->model->save($new_locations);
                            $new_locations['updated'] = isset($exists['id']) ? '✔' : 'X';
                            $new_locations['saved'] = '<span style="color: green">✔</span>';
                            $for_list['data'][] = $new_locations;
                        // }else{
                        //     $new_locations['updated'] = 'X';
                        //     $new_locations['saved'] = '<span style="color: red">X</span>';
                        //     $for_list['data'][] = $new_locations;

                        // }
                    }
                };
                if(isset($for_list) AND is_array($for_list) AND count($for_list) > 0){
                    $response['success'] = TRUE;
                    $response['list'] = view('admin/locations/ajax_list_view', $for_list);
                }else{
                    $response['success'] = FALSE;
                    $response['list'] = "NO RESULTS";
                }
            }else{
                $response['success'] = FALSE;
                $response['list'] = "NO RESULTS";
            }
        }else{
            $response['success'] = FALSE;
            $response['list'] = "NO RESULTS";
        }
        
		return $this->respond($response);
    }
}