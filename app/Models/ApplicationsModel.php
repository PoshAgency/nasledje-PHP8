<?php namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

class ApplicationsModel extends Model
{
    protected $table = 'applications';
	protected $allowedFields = [
                                'parent_id',
                                'title',
                                'slug',
                                'email',
                                'phone',
                                'message',
                                'status',
                                'sort'
                            ];
    protected $returnType     = 'array';
    // protected $protectFields = false; // to disable allowed fields

    protected $primaryKey = 'id';

    protected $useSoftDeletes = true;
    protected $useTimestamps = true;

    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules    = [
        'title'     => 'required|min_length[2]',
        'email'        => 'required|valid_email|is_unique[applications.email,id,{id}]',
        'phone'     => 'required',
        // 'machine'     => 'required',
        // 'difficulty'     => 'required',
        // 'location'     => 'required',
        // 'date'     => 'required',
        // 'time'     => 'required',
        // 'stream_url'     => 'required',
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

	protected $beforeInsert = ['prepare_data'];
	protected $beforeUpdate = ['prepare_data'];

	// public function add_gallery($page_id = 0, $gallery = array())
        // {
        // 	$response['success'] = FALSE;
        // 	$db      = \Config\Database::connect();
        // 	$builder = $db->table('applications_galleries');
        // 	$builder->delete(['page_id' => $page_id]);
        // 	if (count($gallery) > 0)
        // 	{
        // 		$builder->insertBatch($gallery);
        // 	}

        // 	/*
        // 	if (count($users) == 1)
        // 	{
        // 		$response['user_id'] = $users[0]['id'];
        // 		$response['success'] = TRUE;
        // 	}
        // 	else
        // 	{
        // 		$response['error'] = 'Bad username or password.';
        // 	}*/
        // 	return $response;
        // }

        // public function get_gallery($page_id = 0)
        // {
        // 	$response['success'] = FALSE;
        // 	$db      = \Config\Database::connect();
        // 	$builder = $db->table('applications_galleries');
        // 	$response =  $builder->getWhere(['page_id' => $page_id])->getResultArray();
        // 	return $response;
	// }

    public function all_applications($start = 0, $limit = 0, $search_term = NULL, $order = "applications.updated_at desc"){
        $limit_size =  ($limit != 0) ? " LIMIT $start, $limit" : "";
        $search =  ($search_term != NULL) ? "AND applications.title LIKE '%$search_term%'" : "";
        $data = $this->query("SELECT applications.*
                            FROM applications
                            WHERE applications.deleted_at IS NULL
                            " . $search . "
                            GROUP BY applications.id
                            ORDER BY " . $order . "
                            " . $limit_size . "
                        ")->getResultArray();
        return $data;
    }
    public function current($slug = ''){
        $data = $this->query("SELECT applications.*
                                FROM applications
                                WHERE applications.deleted_at IS NULL
                                AND applications.slug = '" . $slug . "'
                            ")->getRowArray();
        return $data;
    }

	protected function prepare_data(array $data)
	{
        if(isset($data['data']['date']) AND Time::createFromFormat("d-m-Y" , $data['data']['date']))
        {
            $tmp = Time::createFromFormat("d-m-Y" , $data['data']['date']);
            $data['data']['date'] = $tmp->toDateString('Y-m-d');
        }
        // if(isset($data['data']['departure_date']) AND Time::createFromFormat("d-m-Y" , $data['data']['departure_date']))
        // {
        //     $tmp = Time::createFromFormat("d-m-Y" , $data['data']['departure_date']);
        //     $data['data']['departure_date'] = $tmp->toDateString('Y-m-d');
        // }
        // if(isset($data['data']['return_date']) AND Time::createFromFormat("d-m-Y" , $data['data']['return_date']))
        // {
        //     $tmp = Time::createFromFormat("d-m-Y" , $data['data']['return_date']);
        //     $data['data']['return_date'] = $tmp->toDateString('Y-m-d');
        // }
        return $data;
	}

}