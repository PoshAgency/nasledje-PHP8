<?php namespace App\Models;

use CodeIgniter\Model;

class DigitalizovanoNasledjePostoviModel extends Model
{
    protected $table = 'digitalizovano_nasledje_postovi';
	protected $allowedFields = ['title','hero_title','description','image','mob_cover_image','content','published','slug','category','table','seo_title','seo_desc','seo_keywords','short_desc','views','status','page_footer_js','sort','page_header_js','banner_img','banner_link','gallery','sections_heading','sections','first_title','author','user_id'];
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
        'slug'        => 'required|alpha_dash|is_unique[digitalizovano_nasledje_postovi.slug,id,{id}]',
        // 'content'     => 'required',
        // 'template'     => 'required',
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

	protected $beforeInsert = ['prepare_data'];
	protected $beforeUpdate = ['prepare_data'];

	public function add_gallery($page_id = 0, $gallery = array())
	{
		$response['success'] = FALSE;
		$db      = \Config\Database::connect();
		$builder = $db->table('digitalizovano_nasledje_postovi_galleries');
		$builder->delete(['page_id' => $page_id]);
		if (count($gallery) > 0)
		{
			$builder->insertBatch($gallery);
		}

		return $response;
	}
	public function get_gallery($page_id = 0)
	{
		$response['success'] = FALSE;
		$db      = \Config\Database::connect();
		$builder = $db->table('digitalizovano_nasledje_postovi_galleries');
		$response =  $builder->getWhere(['page_id' => $page_id])->getResultArray();

		return $response;
	}
    public function all_digitalizovano_nasledje_postovi($start = 0, $limit = 0, $search_term = NULL, $order = "digitalizovano_nasledje_postovi.sort + 0 asc, digitalizovano_nasledje_postovi.created_at desc"){
        $limit_size = ($limit != 0) ? " LIMIT $start, $limit" : "";
        $search = ($search_term != NULL) ? "AND digitalizovano_nasledje_postovi.title LIKE '%$search_term%'" : "";
        $data = $this->query("SELECT digitalizovano_nasledje_postovi.*, digitalizovano_nasledje.title as category_title
                            FROM digitalizovano_nasledje_postovi
                            LEFT JOIN digitalizovano_nasledje ON digitalizovano_nasledje_postovi.category = digitalizovano_nasledje.id
                            WHERE digitalizovano_nasledje_postovi.deleted_at IS NULL
                            " . $search . "
                            GROUP BY digitalizovano_nasledje_postovi.id
                            ORDER BY " . $order . "
                            " . $limit_size . "
                        ")->getResultArray();

                        // echo '<pre>';
                        // print_r($this->getLastQuery());
                        // die();
                        
        return $data;
    }

    public function all_digitalizovano_nasledje_postovi_no_current($start = 0, $limit = 0, $current_id = NULL, $order = "digitalizovano_nasledje_postovi.created_at desc"){
    $limit_size = ($limit != 0) ? " LIMIT $start, $limit" : "";
    $data = $this->query("SELECT digitalizovano_nasledje_postovi.*, digitalizovano_nasledje.title as category_title
                            FROM digitalizovano_nasledje_postovi
                            LEFT JOIN digitalizovano_nasledje ON digitalizovano_nasledje_postovi.category = digitalizovano_nasledje.id
                            WHERE digitalizovano_nasledje_postovi.deleted_at IS NULL
                            AND digitalizovano_nasledje_postovi.status = 0
                            AND digitalizovano_nasledje_postovi.id != " . $current_id . "
                            ORDER BY " . $order . "
                            " . $limit_size . "
                        ")->getResultArray();
    return $data;
    }

    public function current($slug = '')
    {
        $data = $this->query("SELECT digitalizovano_nasledje_postovi.*, digitalizovano_nasledje_postovi_authors.title as author_title, digitalizovano_nasledje_postovi_authors.image as author_image, digitalizovano_nasledje_postovi_authors.description as author_content, CONCAT(subscribers.firstname, ' ', subscribers.lastname) AS subscriber_name
                                        FROM digitalizovano_nasledje_postovi
                                        LEFT JOIN digitalizovano_nasledje_postovi_authors ON digitalizovano_nasledje_postovi_authors.id = digitalizovano_nasledje_postovi.author
                                        LEFT JOIN subscribers ON subscribers.id = digitalizovano_nasledje_postovi.user_id
                                        WHERE digitalizovano_nasledje_postovi.deleted_at IS NULL
                                        AND digitalizovano_nasledje_postovi.slug = '" . $slug . "'
                                    ")->getRowArray();
        return $data;
    }

    function prev_next($id = 0)
	{
		$result = array('prev' => NULL, 'next' => NULL,);

		if($id != 0){
            $tmp = $this->query("SELECT * FROM digitalizovano_nasledje_postovi WHERE deleted_at IS NULL ORDER BY sort asc")->getResultArray();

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
        $data = $this->query("SELECT digitalizovano_nasledje_postovi.*, CONCAT(teachers.firstname, ' ', teachers.lastname) AS teach_name
                                FROM digitalizovano_nasledje_postovi
                                LEFT JOIN teachers ON teachers.id = classes.teacher
                                WHERE digitalizovano_nasledje_postovi.deleted_at IS NULL
                                AND digitalizovano_nasledje_postovi.notification_sent = 0
                                LIMIT 1
                            ")->getRowArray();
        return $data;
    }

	protected function prepare_data(array $data)
	{
		return $data;
	}

}