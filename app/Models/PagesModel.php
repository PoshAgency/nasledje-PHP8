<?php namespace App\Models;

use CodeIgniter\Model;

class PagesModel extends Model
{
    protected $table = 'pages';
	protected $allowedFields = ['parent_id', 'title', 'slug', 'hero_title', 'small_title', 'image', 'mob_cover_image', 'content', 'template', 'sections', 'additional', 'seo_title', 'seo_keywords', 'seo_description', 'sort', 'date_from', 'date_to','description', 'status', 'language'];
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
        'slug'      => 'required|alpha_dash|is_unique[pages.slug,id,{id}]',
        'template'  => 'required',
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

	protected $beforeInsert = ['prepare_data'];
	protected $beforeUpdate = ['prepare_data'];

	public function add_gallery($page_id = 0, $gallery = array())
	{
		$response['success'] = FALSE;
		$db      = \Config\Database::connect();
		$builder = $db->table('pages_galleries');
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
		$response = $db->query('SELECT * FROM pages_galleries WHERE page_id = ' . $page_id . ' ORDER BY id desc')->getResultArray();
		return $response;
	}

    public function all_pages($start = 0, $limit = 0, $search_term = NULL, $order = "sort, pages.updated_at desc", $lang = ''){
        $limit_size = ($limit != 0) ? " LIMIT $start, $limit" : "";
        $search = ($search_term != NULL) ? "AND pages.title LIKE '%$search_term%'" : "";
        // $language = ($lang != '') ? " AND pages.language = '$lang'" : " AND (pages.language = '' OR pages.language = 'rs')";
        // echo '<pre>';
        // echo "SELECT pages.*
        //                     FROM pages
        //                     WHERE pages.deleted_at IS NULL
        //                     " . $search . "
        //                     " . $language . "
        //                     GROUP BY pages.id
        //                     ORDER BY " . $order . "
        //                     " . $limit_size . "
        //                 ";
        // // print_r($data['']);
        // die();
                            // " . $language . "

        $data = $this->query("SELECT pages.*
                            FROM pages
                            WHERE pages.deleted_at IS NULL
                            " . $search . "
                            GROUP BY pages.id
                            ORDER BY " . $order . "
                            " . $limit_size . "
                        ")->getResultArray();

        return $data;
    }

    public function current($slug = '')
    {
        $data = $this->query("SELECT pages.*, difficulty.title as diff,
                                        FROM pages
                                        WHERE pages.deleted_at IS NULL
                                        AND pages.slug = '" . $slug . "'
                                    ")->getRowArray();
        return $data;
    }

    public function cron(){
        $data = $this->query("SELECT pages.*, CONCAT(teachers.firstname, ' ', teachers.lastname) AS teach_name
                                FROM pages
                                LEFT JOIN teachers ON teachers.id = classes.teacher
                                WHERE pages.deleted_at IS NULL
                                AND pages.notification_sent = 0
                                LIMIT 1
                            ")->getRowArray();
        return $data;
    }

	protected function prepare_data(array $data)
	{
		return $data;
	}

}