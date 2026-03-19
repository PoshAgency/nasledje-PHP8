<?php namespace App\Models;

use CodeIgniter\Model;

class InitiativesAuthorsModel extends Model
{
    protected $table = 'initiatives_authors';
	protected $allowedFields = ["title","slug","description","image","status","sort","table","parent"];
	protected $returnType     = 'array';


    protected $primaryKey = 'id';

    protected $useSoftDeletes = true;
    protected $useTimestamps = true;

    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules    = [
        'id'        => 'max_length[19]|is_natural',
        'title'     => 'required|min_length[2]',
        'slug'        => 'required|alpha_dash|is_unique[initiatives_authors.slug,id,{id}]',
        // 'content'     => 'required',
        // 'template'     => 'required',
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

	protected $beforeInsert = ['prepare_data'];
	protected $beforeUpdate = ['prepare_data'];

    public function all_initiatives_authors($start = 0, $limit = 0, $search_term = NULL, $order = "sort, initiatives_authors.published desc"){
        $limit_size = ($limit != 0) ? " LIMIT $start, $limit" : "";
        $search = ($search_term != NULL) ? "AND initiatives_authors.title LIKE '%$search_term%'" : "";
        $data = $this->query("SELECT *
                            -- COALESCE(x.cnt,0) AS classesCount,
                            -- COALESCE(y.cnty,0) AS howtoCount
                            FROM initiatives_authors
                            -- LEFT OUTER JOIN (SELECT initiatives_posts_id, initiatives_posts_selected_classes, count(*) as cnt FROM initiatives_posts_selected_classes WHERE initiatives_posts_selected_classes != 0 GROUP BY initiatives_posts_id) x ON x.initiatives_posts_id = initiatives_authors.id
                            -- LEFT OUTER JOIN (SELECT initiatives_posts_id, initiatives_posts_selected_howto, count(*) as cnty FROM initiatives_posts_selected_howto WHERE initiatives_posts_selected_howto != 0 GROUP BY initiatives_posts_id) y ON y.initiatives_posts_id = initiatives_authors.id
                            -- LEFT JOIN teachers ON teachers.id = initiatives_authors.teacher
                            -- LEFT JOIN subscribers ON subscribers.id = initiatives_authors.user_id
                            WHERE initiatives_authors.deleted_at IS NULL
                            AND initiatives_authors.status = 0
                            -- AND initiatives_authors.author = 1
                            " . $search . "
                            GROUP BY initiatives_authors.id
                            ORDER BY " . $order . "
                            " . $limit_size . "
                        ")->getResultArray();

        return $data;
    }

    public function current($slug = '')
    {
        $data = $this->query("SELECT initiatives_authors.*, difficulty.title as diff,
                                        FROM initiatives_authors
                                        WHERE initiatives_authors.deleted_at IS NULL
                                        AND initiatives_authors.slug = '" . $slug . "'
                                    ")->getRowArray();
        return $data;
    }

    function prev_next($id = 0)
	{
		$result = array('prev' => NULL, 'next' => NULL,);

		if($id != 0){
            $tmp = $this->query("SELECT * FROM initiatives_authors WHERE deleted_at IS NULL ORDER BY sort asc")->getResultArray();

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
        $data = $this->query("SELECT initiatives_authors.*, CONCAT(teachers.firstname, ' ', teachers.lastname) AS teach_name
                                FROM initiatives_authors
                                LEFT JOIN teachers ON teachers.id = classes.teacher
                                WHERE initiatives_authors.deleted_at IS NULL
                                AND initiatives_authors.notification_sent = 0
                                LIMIT 1
                            ")->getRowArray();
        return $data;
    }

	protected function prepare_data(array $data)
	{
		return $data;
	}

}