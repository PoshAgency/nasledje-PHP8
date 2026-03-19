<?php namespace App\Models;

use CodeIgniter\Model;

class ServicesModel extends Model
{
    protected $table = 'services';
	protected $allowedFields = ['parent_id', 'title', 'slug', 'hero_title', 'image', 'content', 'template', 'seo_title', 'seo_keywords', 'seo_description', 'sort', 'date_from', 'date_to','description', 'status', 'updated_at', 'image_alt', 'policies', 'cookies', 'dpo', 'dpa'];
	protected $returnType     = 'array';

    protected $primaryKey = 'id';

    protected $useSoftDeletes = true;
    protected $useTimestamps = true;

    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules    = [
        'title'     => 'required|min_length[2]',
        'slug'        => 'required|alpha_dash|is_unique[services.slug,id,{id}]',
        // 'content'     => 'required',
        'template'     => 'required',
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

	protected $beforeInsert = ['prepare_data'];
	protected $beforeUpdate = ['prepare_data'];

	public function add_gallery($page_id = 0, $gallery = array())
	{
		$response['success'] = FALSE;
		$db      = \Config\Database::connect();
		$builder = $db->table('services_galleries');
		$builder->delete(['page_id' => $page_id]);
		if (count($gallery) > 0)
		{
			$builder->insertBatch($gallery);
		}

		/*
		if (count($users) == 1)
		{
			$response['user_id'] = $users[0]['id'];
			$response['success'] = TRUE;
		}
		else
		{
			$response['error'] = 'Bad username or password.';
		}*/
		return $response;
	}
	public function get_gallery($page_id = 0)
	{
		$response['success'] = FALSE;
		$db      = \Config\Database::connect();
		$builder = $db->table('services_galleries');
		$response =  $builder->getWhere(['page_id' => $page_id])->getResultArray();
		return $response;
	}
    public function all_services($start = 0, $limit = 0, $search_term = NULL, $order = "sort, services.updated_at desc"){
        $limit_size = ($limit != 0) ? " LIMIT $start, $limit" : "";
        $search = ($search_term != NULL) ? "AND services.title LIKE '%$search_term%'" : "";
        $data = $this->query("SELECT services.*
                            -- COALESCE(x.cnt,0) AS classesCount,
                            -- COALESCE(y.cnty,0) AS howtoCount
                            FROM services
                            -- LEFT OUTER JOIN (SELECT services_id, services_selected_classes, count(*) as cnt FROM services_selected_classes WHERE services_selected_classes != 0 GROUP BY services_id) x ON x.services_id = services.id
                            -- LEFT OUTER JOIN (SELECT services_id, services_selected_howto, count(*) as cnty FROM services_selected_howto WHERE services_selected_howto != 0 GROUP BY services_id) y ON y.services_id = services.id
                            -- LEFT JOIN teachers ON teachers.id = services.teacher
                            -- LEFT JOIN subscribers ON subscribers.id = services.user_id
                            WHERE services.deleted_at IS NULL
                            -- AND services.author = 1
                            " . $search . "
                            GROUP BY services.id
                            ORDER BY " . $order . "
                            " . $limit_size . "
                        ")->getResultArray();

        return $data;
    }

    public function current($slug = '')
    {
        $data = $this->query("SELECT services.*, difficulty.title as diff,
                                        FROM services
                                        WHERE services.deleted_at IS NULL
                                        AND services.slug = '" . $slug . "'
                                    ")->getRowArray();
        return $data;
    }

    function prev_next($id = 0)
	{
		$result = array('prev' => NULL, 'next' => NULL,);

		if($id != 0){
            $tmp = $this->query("SELECT * FROM services WHERE deleted_at IS NULL ORDER BY sort asc")->getResultArray();

			if(count($tmp) > 1)
			{
				$total = count($tmp);
				$index_list = array_column($tmp, 'id');
				$index_id = array_search($id, array_column($tmp, 'id'));
				if($index_id !== FALSE){
					if($index_id < $total - 1){
						$result['next'] = $this->where(['id' => $index_list[$index_id + 1]])->first();
					}else{
						$result['next'] = $this->where(['id' => $index_list[0]])->first();
					}

					if($index_id > 0){
						$result['prev'] = $this->where(['id' => $index_list[$index_id - 1]])->first();
					}else{
						$result['prev'] = $this->where(['id' => $index_list[$total - 1]])->first();
					}
				}
			}
		}

        // echo "<pre>";
        // var_dump($result);
        // die();

		return $result;
	}

    public function cron(){
        $data = $this->query("SELECT services.*, CONCAT(teachers.firstname, ' ', teachers.lastname) AS teach_name
                                FROM services
                                LEFT JOIN teachers ON teachers.id = classes.teacher
                                WHERE services.deleted_at IS NULL
                                AND services.notification_sent = 0
                                LIMIT 1
                            ")->getRowArray();
        return $data;
    }

	protected function prepare_data(array $data)
	{
		return $data;
	}

}