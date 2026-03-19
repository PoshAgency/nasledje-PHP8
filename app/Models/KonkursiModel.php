<?php namespace App\Models;

use App\Models\KonkursiIzvestajiModel;
use App\Models\KonkursiIzvestajiSubmitedModel;
use CodeIgniter\Model;

class KonkursiModel extends Model
{
    protected $table = 'konkursi';
	protected $allowedFields = ['title','hero_title','image','first_round','second_round','content','description','published','slug','category','table','seo_title','seo_desc','seo_keywords','short_desc','views','status','page_footer_js','page_header_js','banner_img','banner_link','gallery','sections_heading','sections','first_title','sort'];
	protected $returnType     = 'array';

    protected $primaryKey = 'id';

    protected $useSoftDeletes = true;
    protected $useTimestamps = true;

    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    const ASSIGNEE_STATUSES = [
        0 => 'Pending',
        1 => 'Denied',
        2 => 'Granted'
    ];

    protected $validationRules    = [
        'id'        => 'max_length[19]|is_natural',
        'title'     => 'required|min_length[2]',
        'slug'      => 'required|alpha_dash|is_unique[konkursi.slug,id,{id}]',
        'first_round' => 'required',
        // 'second_round'   => 'required',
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
		$builder = $db->table('konkursi_galleries');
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
		$builder = $db->table('konkursi_galleries');
		$response =  $builder->getWhere(['page_id' => $page_id])->getResultArray();
		return $response;
	}
    public function all_konkursi($start = 0, $limit = 0, $search_term = NULL, $order = "sort, konkursi.first_round desc"){
        $limit_size = ($limit != 0) ? " LIMIT $start, $limit" : "";
        $search = ($search_term != NULL) ? "AND konkursi.title LIKE '%$search_term%'" : "";
        $data = $this->query("SELECT konkursi.*, subscribers.firstname as firstname, subscribers.lastname as lastname, subscribers.image as image, IF(CURDATE() > konkursi.second_round, 1, 0) as is_closed
                            FROM konkursi
                            LEFT JOIN konkursi_assignee ON konkursi_assignee.konkurs_id = konkursi.id
                            LEFT JOIN subscribers ON subscribers.id = konkursi_assignee.user_id
                            WHERE konkursi.deleted_at IS NULL
                            AND konkursi.status = 0
                            -- AND konkursi.author = 1
                            " . $search . "
                            GROUP BY konkursi.id
                            ORDER BY " . $order . "
                            " . $limit_size . "
                        ")->getResultArray();

        return $data;
    }

    public function all_konkursi_active($start = 0, $limit = 0, $search_term = NULL, $order = "konkursi.sort, konkursi.created_at desc")
    {
        $KonkursiIzvestajiModel = new KonkursiIzvestajiModel();
        $KonkursiIzvestajiSubmitedModel = new KonkursiIzvestajiSubmitedModel();

        $limit_size = ($limit != 0) ? " LIMIT $start, $limit" : "";
        $search = ($search_term != NULL) ? "AND konkursi.title LIKE '%$search_term%'" : "";
        $data = $this->query("SELECT konkursi.*, subscribers.firstname as firstname, subscribers.lastname as lastname, subscribers.image as image, IF(CURDATE() > konkursi.second_round, 1, 0) as is_closed, konkursi_assignee.status as konkurs_status
                            FROM konkursi
                            LEFT JOIN subscribers ON subscribers.id = " . (session('user_id') != NULL ? session('user_id') : 0) . "
                            LEFT JOIN konkursi_assignee ON konkursi_assignee.konkurs_id = konkursi.id AND subscribers.id = konkursi_assignee.user_id
                            WHERE konkursi.deleted_at IS NULL
                            -- AND konkursi.status = 0
                            AND CURDATE() <= IF(konkursi.second_round IS NOT NULL, konkursi.second_round, konkursi.first_round)
                            -- AND (CURDATE() > second_round)
                            -- AND konkursi.author = 1
                            " . $search . "
                            GROUP BY konkursi.id
                            ORDER BY " . $order . "
                            " . $limit_size . "
                        ")->getResultArray();

        foreach ($data as $key => $value) {
            $data[$key]['izvestaji'] = $KonkursiIzvestajiModel->where(['konkurs_id' => $value['id']])->findAll();
            if(isset($data[$key]['izvestaji']) AND is_array($data[$key]['izvestaji']) AND count($data[$key]['izvestaji']) > 0){
                foreach ($data[$key]['izvestaji'] as $key2 => $value2) {
                    $data[$key]['izvestaji'][$key2]['submited'] = $KonkursiIzvestajiSubmitedModel->where(['izvestaj_id' => $value2['id']])->findAll();
                }
            }
        }

        return $data;
    }

    public function my_konkursi_active($start = 0, $limit = 0, $search_term = NULL, $order = "konkursi.sort, konkursi.created_at desc")
    {
        $KonkursiIzvestajiModel = new KonkursiIzvestajiModel();
        $KonkursiIzvestajiSubmitedModel = new KonkursiIzvestajiSubmitedModel();
        $limit_size = ($limit != 0) ? " LIMIT $start, $limit" : "";
        $search = ($search_term != NULL) ? "AND konkursi.title LIKE '%$search_term%'" : "";
        $data = $this->query("SELECT 
                            konkursi.*,
                            IF(CURDATE() > IF(konkursi.second_round IS NOT NULL, konkursi.second_round, konkursi.first_round), 1, 0) as is_closed, 
                            GROUP_CONCAT(konkursi_assignee.user_id) as konkurs_users,
                            konkursi_assignee.status as konkurs_status,
                            " . (session('user_id') != NULL ? session('user_id') : 0) . " as user
                            FROM konkursi
                            LEFT JOIN subscribers ON subscribers.id = " . (session('user_id') != NULL ? session('user_id') : 0) . "
                            LEFT JOIN konkursi_assignee ON konkursi_assignee.konkurs_id = konkursi.id AND subscribers.id = konkursi_assignee.user_id
                            WHERE konkursi.deleted_at IS NULL
                            AND CURDATE() <= IF(konkursi.second_round IS NOT NULL, konkursi.second_round, konkursi.first_round)
                            GROUP BY konkursi.id
                            HAVING user IN(konkurs_users)
                            AND is_closed = 0
                            ORDER BY " . $order . "
                            " . $limit_size . "
                        ")->getResultArray();

        foreach ($data as $key => $value) {
            $data[$key]['izvestaji'] = $KonkursiIzvestajiModel->where(['konkurs_id' => $value['id']])->findAll();
            if(isset($data[$key]['izvestaji']) AND is_array($data[$key]['izvestaji']) AND count($data[$key]['izvestaji']) > 0){
                foreach ($data[$key]['izvestaji'] as $key2 => $value2) {
                    $data[$key]['izvestaji'][$key2]['submited'] = $KonkursiIzvestajiSubmitedModel->query("SELECT created_at FROM konkursi_izvestaji_submited WHERE izvestaj_id = " . $value2['id'] . " AND user_id = " . session('user_id') . " ORDER BY created_at DESC LIMIT 1")->getRowArray();
                }
            }
        }

        return $data;
    }

    public function my_konkursi_closed($start = 0, $limit = 0, $search_term = NULL, $order = "konkursi.sort, konkursi.created_at desc"){
        $limit_size = ($limit != 0) ? " LIMIT $start, $limit" : "";
        $search = ($search_term != NULL) ? "AND konkursi.title LIKE '%$search_term%'" : "";
        $data = $this->query("SELECT 
                            konkursi.*,
                            IF(CURDATE() > IF(konkursi.second_round IS NOT NULL, konkursi.second_round, konkursi.first_round), 1, 0) as is_closed, 
                            GROUP_CONCAT(konkursi_assignee.user_id) as konkurs_users, 
                            " . (session('user_id') != NULL ? session('user_id') : 0) . " as user
                            FROM konkursi
                            LEFT JOIN subscribers ON subscribers.id = " . (session('user_id') != NULL ? session('user_id') : 0) . "
                            LEFT JOIN konkursi_assignee ON konkursi_assignee.konkurs_id = konkursi.id AND subscribers.id = konkursi_assignee.user_id
                            WHERE konkursi.deleted_at IS NULL
                            AND CURDATE() > IF(konkursi.second_round IS NOT NULL, konkursi.second_round, konkursi.first_round)
                            GROUP BY konkursi.id
                            HAVING user IN(konkurs_users)
                            AND is_closed = 1
                            ORDER BY " . $order . "
                            " . $limit_size . "
                        ")->getResultArray();

        return $data;
    }

    public function all_konkursi_closed($start = 0, $limit = 0, $search_term = NULL, $order = "konkursi.sort, konkursi.created_at desc"){
        $limit_size = ($limit != 0) ? " LIMIT $start, $limit" : "";
        $search = ($search_term != NULL) ? "AND konkursi.title LIKE '%$search_term%'" : "";
        $data = $this->query("SELECT konkursi.*, subscribers.firstname as firstname, subscribers.lastname as lastname, subscribers.image as image, IF(CURDATE() > IF(konkursi.second_round IS NOT NULL, konkursi.second_round, konkursi.first_round), 1, 0) as is_closed
                            -- IF(CURDATE() > IF(second_round IS NOT NULL, second_round, first_round), 1, 0) as is_closed
                            FROM konkursi
                            LEFT JOIN subscribers ON subscribers.id = " . (session('user_id') != NULL ? session('user_id') : 0) . "
                            LEFT JOIN konkursi_assignee ON konkursi_assignee.konkurs_id = konkursi.id AND subscribers.id = konkursi_assignee.user_id
                            WHERE konkursi.deleted_at IS NULL
                            -- AND konkursi.status = 1
                            AND CURDATE() > IF(konkursi.second_round IS NOT NULL, konkursi.second_round, konkursi.first_round)
                            -- AND konkursi.author = 1
                            " . $search . "
                            GROUP BY konkursi.id
                            ORDER BY " . $order . "
                            " . $limit_size . "
                        ")->getResultArray();

        return $data;
    }

    public function all_posts_no_current($start = 0, $limit = 0, $current_id = NULL, $order = "konkursi.created_at desc"){
    $limit_size = ($limit != 0) ? " LIMIT $start, $limit" : "";
    $data = $this->query("SELECT konkursi.*, konkursi_assignee.title as author_title, konkursi_assignee.image as author_image, konkursi_assignee.description as author_content
                            FROM konkursi
                            LEFT JOIN konkursi_assignee ON konkursi_assignee.id = konkursi.author
                            WHERE konkursi.deleted_at IS NULL
                            AND konkursi.status = 0
                            AND konkursi.id != " . $current_id . "
                            ORDER BY " . $order . "
                            " . $limit_size . "
                        ")->getResultArray();
    return $data;
    }

    public function current($id = '')
    {
        $data = $this->query("SELECT konkursi.*, 
                                        konkursi_assignee.status as konkurs_asignee_status,
                                        konkursi_assignee.note as konkurs_asignee_note,
                                        konkursi_assignee.created_at as konkurs_asignee_date
                                        FROM konkursi
                                        LEFT JOIN subscribers ON subscribers.id = " . (session('user_id') != NULL ? session('user_id') : 0) . "
                                        LEFT JOIN konkursi_assignee ON konkursi_assignee.konkurs_id = konkursi.id AND konkursi_assignee.user_id = " . (session('user_id') != NULL ? session('user_id') : 0) . "
                                        WHERE konkursi.deleted_at IS NULL
                                        AND konkursi.id = '" . $id . "'
                                    ")->getRowArray();
        return $data;
    }

    function prev_next($id = 0)
	{
		$result = array('prev' => NULL, 'next' => NULL,);

		if($id != 0){
            $tmp = $this->query("SELECT * FROM konkursi WHERE deleted_at IS NULL ORDER BY sort asc")->getResultArray();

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
        $data = $this->query("SELECT konkursi.*, CONCAT(teachers.firstname, ' ', teachers.lastname) AS teach_name
                                FROM konkursi
                                LEFT JOIN teachers ON teachers.id = classes.teacher
                                WHERE konkursi.deleted_at IS NULL
                                AND konkursi.notification_sent = 0
                                LIMIT 1
                            ")->getRowArray();
        return $data;
    }

	protected function prepare_data(array $data)
	{
		return $data;
	}

}