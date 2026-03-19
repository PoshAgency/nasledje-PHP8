<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

class Exercises extends Admincontroller
{
	use ResponseTrait;

	public function __construct() {
		parent::__construct();
		$this->model = model('ExercisesModel');

        $db = \Config\Database::connect();
		$this->machines = $db->query('SELECT *, COALESCE(x.cnt,0) AS countMachine
                                            FROM machines
                                            LEFT OUTER JOIN (SELECT exercise_machine, count(*) AS cnt FROM exercises_machine GROUP BY exercise_machine) x ON x.exercise_machine = machines.id
                                            HAVING countMachine > 0
                                      ')->getResultArray();
		$this->difficulty = $db->query('SELECT *, COALESCE(x.cnt,0) AS countExercises
                                            FROM difficulty
                                            LEFT OUTER JOIN (SELECT difficulty, count(*) AS cnt FROM exercises WHERE deleted_at IS NULL GROUP BY difficulty) x ON x.difficulty = difficulty.id
                                            HAVING countExercises > 0
                                        ')->getResultArray();
		$this->languages = $db->query('SELECT *, COALESCE(x.cnt,0) AS countExercises
                                            FROM languages
                                            LEFT OUTER JOIN (SELECT language, count(*) AS cnt FROM exercises WHERE deleted_at IS NULL GROUP BY language) x ON x.language = languages.id
                                            HAVING countExercises > 0
                                        ')->getResultArray();
		$this->duration_less10 = $db->query('SELECT count(*) AS cnt FROM exercises WHERE deleted_at IS NULL AND duration < 600')->getResultArray();
		$this->duration_less25 = $db->query('SELECT count(*) AS cnt FROM exercises WHERE deleted_at IS NULL AND duration > 600 AND duration < 1500')->getResultArray();
		$this->duration_more25 = $db->query('SELECT count(*) AS cnt FROM exercises WHERE deleted_at IS NULL AND duration > 1500')->getResultArray();

		$this->body_parts = $db->query('SELECT *, COALESCE(x.cnt,0) AS countBodyParts
                                            FROM body_parts
                                            LEFT OUTER JOIN (SELECT exercise_body_parts, count(*) AS cnt FROM exercises_body_parts GROUP BY exercise_body_parts) x ON x.exercise_body_parts = body_parts.id
                                            HAVING countBodyParts > 0
                                        ')->getResultArray();
        $this->all_teachers = $db->query('SELECT *, COALESCE(x.cnt,0) AS countExercises
                                            FROM teachers
                                            LEFT OUTER JOIN (SELECT teacher, count(*) AS cnt FROM exercises WHERE deleted_at IS NULL GROUP BY teacher) x ON x.teacher = teachers.id
                                            HAVING countExercises > 0
                                            ORDER BY firstname ASC
                                          ')->getResultArray();

	}

    public function index()
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
		$data['pending'] = $this->pending_classes;

        $data['machines'] = $this->machines;
        $data['languages'] = $this->languages;
        $data['difficulty'] = $this->difficulty;
        $data['duration_less10'] = $this->duration_less10;
        $data['duration_less25'] = $this->duration_less25;
        $data['duration_more25'] = $this->duration_more25;
        $data['body_parts'] = $this->body_parts;
        $data['all_teachers'] = $this->all_teachers;

        $data['sort_by'] = "Date Added";
        $data['all_exercises'] = $this->model->all_exercises(0, session('per_page'), NULL, 'exercises.created_at DESC', "0,1");
        $data['exercises_count'] = count($this->model->all_exercises(0, 0, NULL, 'exercises.created_at DESC', "0,1"));
        $data['page'] = 1;

        echo view('admin/exercises/index_view', $data);
    }

    public function pending($page = 1)
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        $data['pending'] = $this->pending_classes;

        $data['machines'] = $this->machines;
        $data['languages'] = $this->languages;
        $data['difficulty'] = $this->difficulty;
        $data['duration_less10'] = $this->duration_less10;
        $data['duration_less25'] = $this->duration_less25;
        $data['duration_more25'] = $this->duration_more25;
        $data['body_parts'] = $this->body_parts;
        $data['all_teachers'] = $this->all_teachers;

        $data['sort_by'] = "Date Added";
        $data['all_exercises'] = $this->model->all_pending(($page * session('per_page')) - session('per_page'), session('per_page'));
        $data['exercises_count'] = count($this->model->all_pending());
        // $data['exercises_count'] = $this->model->countAllResults();
        $data['page'] = 1;

        echo view('admin/exercises/pending_view', $data);
    }

    public function page($page = 1)
    {
        $post = $this->request->getPost();
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        $data['pending'] = $this->pending_classes;

        $data['machines'] = $this->machines;
        $data['languages'] = $this->languages;
        $data['difficulty'] = $this->difficulty;
        $data['duration_less10'] = $this->duration_less10;
        $data['duration_less25'] = $this->duration_less25;
        $data['duration_more25'] = $this->duration_more25;
        $data['body_parts'] = $this->body_parts;
        $data['all_teachers'] = $this->all_teachers;

        $data['machines'] = $this->machines;
        $data['difficulty'] = $this->difficulty;
        $data['duration_less10'] = $this->duration_less10;
        $data['duration_less25'] = $this->duration_less25;
        $data['duration_more25'] = $this->duration_more25;
        $data['body_parts'] = $this->body_parts;
        $data['all_teachers'] = $this->all_teachers;

        $data['sort_by'] = "Date Added";
        $data['all_exercises'] = $this->model->all_exercises(($page * session('per_page')) - session('per_page'), session('per_page'), NULL, 'exercises.created_at DESC', "0, 1");
        $data['exercises_count'] = count($this->model->all_exercises(0, 0, NULL, 'exercises.created_at DESC', "0,1"));
        $data['page'] = $page;

        echo view('admin/exercises/index_view', $data);
    }

    public function filter($page = 1)
    {
        $post = $this->request->getPost();
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        $data['pending'] = $this->pending_classes;

        $data['machines'] = $this->machines;
        $data['languages'] = $this->languages;
        $data['difficulty'] = $this->difficulty;
        $data['duration_less10'] = $this->duration_less10;
        $data['duration_less25'] = $this->duration_less25;
        $data['duration_more25'] = $this->duration_more25;
        $data['body_parts'] = $this->body_parts;
        $data['all_teachers'] = $this->all_teachers;

        $data['order'] =  'exercises.created_at DESC';
        // $data['order'] =  isset($post['order']) ? $post['order'] : 'exercises.created_at DESC';
        $data['search'] =  isset($post['search']) ? $post['search'] : '';

        $data['filter'] = $post;

        $data['sort_by'] = "Date Added";
        $data['all_exercises'] = $this->model->filter_exercises_admin(($page * session('per_page')) - session('per_page'), 10000, $data['search'], $data['order'], $post);
        $data['exercises_count'] = count($data['all_exercises']);
        $data['page'] = $page;

        // echo '<pre>';
        // print_r($data);
        // echo '</pre>';
        echo view('admin/exercises/filter_view', $data);
    }

    public function search()
    {
        $data = $this->request->getPost();
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        $data['pending'] = $this->pending_classes;

        $data['machines'] = $this->machines;
        $data['languages'] = $this->languages;
        $data['difficulty'] = $this->difficulty;
        $data['duration_less10'] = $this->duration_less10;
        $data['duration_less25'] = $this->duration_less25;
        $data['duration_more25'] = $this->duration_more25;
        $data['body_parts'] = $this->body_parts;
        $data['all_teachers'] = $this->all_teachers;

        $data['all_exercises'] = $this->model->all_exercises(0, session('per_page'), $data['search_term'], 'exercises.created_at DESC', "0, 1");
        $data['exercises_count'] = count($this->model->all_exercises(0, 0, $data['search_term'], 'exercises.created_at DESC', "0, 1"));
        $data['sort_by'] = "Date Added";
        $data['page'] = 1;

        echo view('admin/exercises/index_view', $data);
    }

    public function sort_by($type = 'exercises.title', $direction = 'desc')
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        $data['pending'] = $this->pending_classes;
        $data['all_exercises'] = $this->model->all_exercises(0, session('per_page'), NULL, ($type. " " . $direction), "0, 1");

        $data['machines'] = $this->machines;
        $data['languages'] = $this->languages;
        $data['difficulty'] = $this->difficulty;
        $data['duration_less10'] = $this->duration_less10;
        $data['duration_less25'] = $this->duration_less25;
        $data['duration_more25'] = $this->duration_more25;
        $data['body_parts'] = $this->body_parts;
        $data['all_teachers'] = $this->all_teachers;

        $data['exercises_count'] = count($data['all_exercises']);
        $types = array(
            "exercises.created_atdesc" => "Date Added",
            "exercises.titleasc" => "Ascending",
            "exercises.titledesc" => "Descending",
            "countViewdesc" => "Popularity",
            "exerciseRatedesc" => "Best Rated"
        );
        $data['sort_by'] = $types[$type.$direction];
        $data['page'] = 1;

        echo view('admin/exercises/index_view', $data);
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
			exercises.*,
			IF(exercises.deleted_at IS NULL, 0, 1) as deleted
			FROM exercises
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
				exercises.id LIKE '%" . $searchValue . "%'
				OR exercises.title LIKE '%" . $searchValue . "%'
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
        $data['pending'] = $this->pending_classes;

        $db = \Config\Database::connect();
		$data['machines'] = $db->query('SELECT * FROM machines')->getResultArray();
		$data['languages'] = $db->query('SELECT * FROM languages')->getResultArray();
		$data['difficulty'] = $db->query('SELECT * FROM difficulty')->getResultArray();
		$data['body_parts'] = $db->query('SELECT * FROM body_parts')->getResultArray();
		$data['accessories'] = $db->query('SELECT * FROM accessories')->getResultArray();
		$data['springs'] = $db->query('SELECT * FROM springs')->getResultArray();
        $data['all_teachers'] = $teachers_model->findAll();
		$current_machines = $db->query("SELECT * FROM exercises_machine WHERE exercise_id = " . $edit_id)->getResultArray();
        if(!empty($current_machines)){
            foreach($current_machines as $k => $single){
                $data['current_machines'][] = $single['exercise_machine'] ;
            }
        }else{
            $data['current_machines'] = 0;
        }
		$current_body_parts = $db->query("SELECT * FROM exercises_body_parts WHERE exercise_id = " . $edit_id)->getResultArray();
        if(!empty($current_body_parts)){
            foreach($current_body_parts as $k => $single){
                $data['current_body_parts'][] = $single['exercise_body_parts'] ;
            }
        }else{
            $data['current_body_parts'] = 0;
        }
		$current_accessories = $db->query("SELECT * FROM exercises_accessories WHERE exercise_id = " . $edit_id)->getResultArray();
        if(!empty($current_accessories)){
            foreach($current_accessories as $k => $single){
                $data['current_accessories'][] = $single['exercise_accessories'] ;
            }
        }else{
            $data['current_accessories'] = 0;
        }
		$current_springs = $db->query("SELECT * FROM exercises_springs WHERE exercise_id = " . $edit_id)->getResultArray();
        if(!empty($current_springs)){
            foreach($current_springs as $k => $single){
                $data['current_springs'][] = $single['exercise_springs'] ;
            }
        }else{
            $data['current_springs'] = 0;
        }

        $data['current'] = $this->model->where(['id' => $edit_id])->first();

		/*
		echo '<pre>';
		var_dump($data);
		die();
		*/

		return view('admin/exercises/edit_view', $data);
    }

    public function edit_bulk()
    {
        $data = $this->request->getPost();
        $data['pending'] = $this->pending_classes;

        // echo '<pre>';
        // print_r(explode(',', ($data['ids'])));
        // echo '</pre>';
        // die();
        $teachers_model = model('TeachersModel');

        $data['logged_user'] = $this->admin;
        $data['settings'] = $this->settings;

        $db = \Config\Database::connect();
        $data['machines'] = $db->query('SELECT * FROM machines')->getResultArray();
		$data['languages'] = $db->query('SELECT * FROM languages')->getResultArray();
        $data['difficulty'] = $db->query('SELECT * FROM difficulty')->getResultArray();
        $data['body_parts'] = $db->query('SELECT * FROM body_parts')->getResultArray();
        $data['accessories'] = $db->query('SELECT * FROM accessories')->getResultArray();
        $data['springs'] = $db->query('SELECT * FROM springs')->getResultArray();
        $data['all_teachers'] = $teachers_model->findAll();

        $ids = explode(',', ($data['ids']));
        foreach($ids as $key => $id){
            $data['current_exercises'][] = $this->model->where(['id' => $id])->first();
            $current_machines = $db->query("SELECT * FROM exercises_machine WHERE exercise_id = " . $id)->getResultArray();
            if(!empty($current_machines)){
                foreach($current_machines as $k => $single){
                    $data['current_machines'][$id][] = $single['exercise_machine'] ;
                }
            }else{
                $data['current_machines'][$id] = 0;
            }
            $current_body_parts = $db->query("SELECT * FROM exercises_body_parts WHERE exercise_id = " . $id)->getResultArray();
            if(!empty($current_body_parts)){
                foreach($current_body_parts as $k => $single){
                    $data['current_body_parts'][$id][] = $single['exercise_body_parts'] ;
                }
            }else{
                $data['current_body_parts'][$id] = 0;
            }
            $current_accessories = $db->query("SELECT * FROM exercises_accessories WHERE exercise_id = " . $id)->getResultArray();
            if(!empty($current_accessories)){
                foreach($current_accessories as $k => $single){
                    $data['current_accessories'][$id][] = $single['exercise_accessories'] ;
                }
            }else{
                $data['current_accessories'][$id] = 0;
            }
            $current_springs = $db->query("SELECT * FROM exercises_springs WHERE exercise_id = " . $id)->getResultArray();
            if(!empty($current_springs)){
                foreach($current_springs as $k => $single){
                    $data['current_springs'][$id][] = $single['exercise_springs'] ;
                }
            }else{
                $data['current_springs'][$id] = 0;
            }
        }

		// echo '<pre>';
		// print_r($data);
		// die();

		return view('admin/exercises/multi_edit_view', $data);
    }

    public function multi()
    {
        $data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
        $data['pending'] = $this->pending_classes;

		return view('admin/exercises/multi_view', $data);
    }

    public function save_batch()
    {
		$data = $this->request->getPost();
        foreach($data as $key => $single_field){
            if(is_array($single_field)){
                $db      = \Config\Database::connect();
                $builder = $db->table('exercises');
                foreach($single_field as $k => $v){
                    $fields[$k][$key] = $v;
                }
            }
        }
        if (count($fields) > 0){
            $builder->insertBatch($fields);
        }
		return redirect('admin/exercises');
    }
    public function reject_exercise()
    {
        $email_model = model('EmailModel');
        $TeachersModel = model('TeachersModel');
        $ExercisesModel = model('ExercisesModel');
		$request = service('request');
        $data = $request->getPost();

        $save_exercise = array('id' => $data['exercise_id'], 'status' => 3, 'reason' => $data['reason']);
        $response['success'] = $ExercisesModel->save($save_exercise);

        $teacher = $TeachersModel->where(["id" => $data['teacher_id']])->first();

        if(!empty($teacher)){
            $subject = 'Your LOD video is rejected';
            $data_template = [
                'exercise_title' => $data['exercise_title'],
                'exercise_date' => $data['exercise_date'],
                'description' => $data['reason'],
            ];
            $template = 'front/email_templates/rejected-video';
            $to = $teacher['email'];
            $response['reason_email_sent'] = $email_model->send_template($to, FALSE, $subject, $data_template, $template);
        }

		return $this->respond($response);
    }

    public function save()
    {
        $email_model = model('EmailModel');
        $TeachersModel = model('TeachersModel');
		$validation =  \Config\Services::validation();
		$data = $this->request->getPost();
		$validation->reset();
        if($data['status'] == 1){
            $rules = [
                'title'         => 'required|min_length[2]',
                'slug'          => 'required|alpha_dash|is_unique[exercises.slug,id,{id}]',
            ];
        }else{
            $rules = [
                'title'         => 'required|min_length[2]',
                'slug'          => 'required|alpha_dash|is_unique[exercises.slug,id,{id}]',
                'video'         => 'required',
                'machine'       => 'required',
                'language'      => 'required',
                'difficulty'    => 'required',
            ];
        }
        $response['rules'] = $rules;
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
                $file->move(ROOTPATH . 'public/uploads/exercises', $name);

				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'public/uploads/exercises/' . $name)
				// 	->resize(750, 410, true, 'width')
				// 	->save(ROOTPATH . 'public/uploads/exercises/' . $name, 90);

				// \Config\Services::image()
				// 	->withFile(ROOTPATH . 'public/uploads/exercises/' . $name)
				// 	->resize(510, 300, true, 'width')
				// 	->save(ROOTPATH . 'public/uploads/exercises/thumb_' . $name, 100);

                $data['image'] = 'uploads/exercises/' . $name;
                // $data['image_small'] = 'uploads/exercises/thumb_' . $name;
			}
            // $response['img_removed'] = $data['image_removed'];
            // return $this->respond($response);
            // die();
            if(isset($data['image_removed']) AND $data['image_removed'] == 1){
                $data['image'] = "";
            }
            unset($data['image_removed']);

			$response['validation'] = $validation->getErrors();
			if($this->model->save($data)){
                $response['success'] = TRUE;
            }else{
                $response['success'] = $this->model->errors();
            }
			$response['inserted_id'] = $data['id'] > 0 ? $data['id'] : $this->model->getInsertID();

            !isset($data['accessories']) ? $data['accessories'] = [] : '';
            !isset($data['springs']) ? $data['springs'] = [] : '';
            !isset($data['body_parts']) ? $data['body_parts'] = [] : '';
            !isset($data['machine']) ? $data['machine'] = [] : '';

            foreach($data as $key => $single_field){
                if(is_array($single_field)){
                    $db      = \Config\Database::connect();
                    $builder = $db->table('exercises_' . $key);
                    $builder->delete(['exercise_id' => $data['id']]);
                    $fields = array();
                    foreach($single_field as $k => $v){
                        $fields[] = array(
                            'exercise_id' => $response['inserted_id'],
                            'exercise_' . $key => $v,
                            'date' => date('Y-m-d'),
                        );
                    }
                    if (count($fields) > 0){
                        $builder->insertBatch($fields);
                    }
                }
            }

            if(isset($data['teacher']) AND $data['teacher'] != ''){
                $teacher = $TeachersModel->where(["id" => $data['teacher']])->first();
                if($data['prev_status'] == 2){
                    $subject = 'Your LOD video is approved';
                    $data_template = [
                        'exercise_title' => $data['title'],
                        // 'exercise_date' => $data['created_at']
                    ];
                    $template = 'front/email_templates/approved-video';
                    $to = $teacher['email'];
                    $response['teacher_approved_email_sent'] = $email_model->send_template($to, FALSE, $subject, $data_template, $template);
                }
            }
		}
		$response['data'] = $data;
		//echo json_encode($response);
		return $this->respond($response);
    }
}