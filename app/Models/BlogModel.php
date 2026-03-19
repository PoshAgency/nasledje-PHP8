<?php namespace App\Models;

use CodeIgniter\Model;

class BlogModel extends Model
{
    protected $table = 'blog';
	protected $allowedFields = ['parent_id', 'title', 'hero_title', 'slug', 'image', 'cover_image', 'mob_cover_image', 'content', 'category', 'seo_title', 'seo_keywords', 'seo_description', 'sort', 'date_from', 'date_to','description', 'status', 'updated_at', 'published', 'yellow_section_text', 'yellow_section_button_text', 'language', 'tags'];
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
        'slug'        => 'required|alpha_dash|is_unique[blog.slug,id,{id}]',
        // 'content'     => 'required',
        // 'template'     => 'required',
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

	protected $beforeInsert = ['prepare_data'];
	protected $beforeUpdate = ['prepare_data'];

	public function get_gallery($page_id = 0)
	{
		$response['success'] = FALSE;
		$db      = \Config\Database::connect();
		$builder = $db->table('blog_galleries');
		$response =  $builder->getWhere(['page_id' => $page_id])->getResultArray();
        
		return $response;
	}
	public function get_gallery2($page_id = 0)
	{
		$response['success'] = FALSE;
		$db      = \Config\Database::connect();
		$builder = $db->table('blog_galleries2');
		$response =  $builder->getWhere(['page_id' => $page_id])->getResultArray();
		return $response;
	}
	public function get_gallery3($page_id = 0)
	{
		$response['success'] = FALSE;
		$db      = \Config\Database::connect();
		$builder = $db->table('blog_galleries3');
		$response =  $builder->getWhere(['page_id' => $page_id])->getResultArray();
		return $response;
	}

    public function all_posts($start = 0, $limit = 0, $search_term = NULL, $order = "blog.published desc, blog.updated_at desc", $lang = ''){
        $categories = $this->query("SELECT id, title, slug FROM blog_categories WHERE deleted_at IS NULL")->getResultArray();

        $order_by = $order == NULL ? "blog.published desc, blog.updated_at desc" : $order;
        $limit_size = ($limit != 0) ? " LIMIT $start, $limit" : "";
        $search = ($search_term != NULL) ? "AND blog.title LIKE '%$search_term%'" : "";
        $language = ($lang != '') ? " AND blog.language = '$lang'" : " AND blog.language = ''";
        $data = $this->query("SELECT blog.*
                                FROM blog
                                LEFT JOIN blog_categories ON blog_categories.id IN (blog.category)
                                WHERE blog.deleted_at IS NULL
                                AND blog.status = 0
                                " . $search . "
                                " . $language . "
                                ORDER BY " . $order_by . "
                                " . $limit_size . "
                            ")->getResultArray();
        if(count($data) > 0){
            foreach($data as $key => $single){
                $data[$key]['category_title'] = [];
                $data[$key]['category_slug'] = [];
                $blog_categories = json_decode($single['category'], TRUE);
                foreach($categories as $key2 => $single2){
                    if(is_array($blog_categories)){
                        if(in_array($single2['id'], $blog_categories)){
                            $data[$key]['category_title'][] = $single2['title'];
                            $data[$key]['category_slug'][] = $single2['slug'];
                        }
                    }else{
                        if($single2['id'] == $single['category']){
                            $data[$key]['category_title'][] = $single2['title'];
                            $data[$key]['category_slug'][] = $single2['slug'];
                        }
                    }
                }
                $data[$key]['all_cats'] = implode(', ', $data[$key]['category_title']);
                $data[$key]['blog_classes'] = implode(' ', $data[$key]['category_slug']);
            }
        }

        return $data;
    }

    public function all_posts_no_current($start = 0, $limit = 0, $current_id = NULL, $order = "blog.published desc, blog.updated_at desc"){
        $categories = $this->query("SELECT id, title, slug FROM blog_categories WHERE deleted_at IS NULL")->getResultArray();

        $limit_size = ($limit != 0) ? " LIMIT $start, $limit" : "";
        $data = $this->query("SELECT blog.*
                                FROM blog
                                LEFT JOIN blog_categories ON blog_categories.id IN (blog.category)
                                WHERE blog.deleted_at IS NULL
                                AND blog.status = 0
                                AND blog.id != " . $current_id . "
                                ORDER BY " . $order . "
                                " . $limit_size . "
                            ")->getResultArray();
        return $data;
    }

    public function all_categories(){
        $data = $this->query("SELECT * FROM blog_categories WHERE blog_categories.deleted_at IS NULL AND status = 0 ORDER BY sort ASC")->getResultArray();

        return $data;
    }

    public function all_posts_category($start = 0, $limit = 0, $category = null, $lang = ''){
        $categories = $this->query("SELECT id, title, slug FROM blog_categories WHERE deleted_at IS NULL")->getResultArray();
        $language = ($lang != '') ? " AND blog.language = '$lang'" : " AND blog.language = ''";

        $limit_size = ($limit != 0) ? " LIMIT $start, $limit" : "";
        $data = $this->query("SELECT blog.*, blog_categories.title AS category_title, blog_categories.slug AS category_slug
                            FROM blog
                            LEFT JOIN blog_categories ON blog_categories.id = blog.category
                            WHERE blog.deleted_at IS NULL
                            AND blog.status = 0
                            " . $language . "
                            " . ($category ? "AND blog.category LIKE '%" . $category . "%'" : '') . "
                            GROUP BY blog.id
                            ORDER BY blog.published desc, blog.updated_at desc
                            " . $limit_size . "
                        ")->getResultArray();
        if(count($data) > 0){
            foreach($data as $key => $single){
                $data[$key]['category_title'] = [];
                $data[$key]['category_slug'] = [];
                $blog_categories = json_decode($single['category'], TRUE);
                foreach($categories as $key2 => $single2){
                    if(is_array($blog_categories)){
                        if(in_array($single2['id'], $blog_categories)){
                            $data[$key]['category_title'][] = $single2['title'];
                            $data[$key]['category_slug'][] = $single2['slug'];
                        }
                    }else{
                        if($single2['id'] == $single['category']){
                            $data[$key]['category_title'][] = $single2['title'];
                            $data[$key]['category_slug'][] = $single2['slug'];
                        }
                    }
                }
                $data[$key]['all_cats'] = implode(', ', $data[$key]['category_title']);
                $data[$key]['blog_classes'] = implode(' ', $data[$key]['category_slug']);
            }
        }

        return $data;
    }

    public function current($slug = '')
    {
        $categories = $this->query("SELECT id, title, slug FROM blog_categories WHERE deleted_at IS NULL")->getResultArray();

        $data = $this->query("SELECT blog.*
                                        FROM blog
                                        WHERE blog.deleted_at IS NULL
                                        AND blog.slug = '" . $slug . "'
                                    ")->getRowArray();
        if($data != NULL){
            $data['category_title'] = [];
            $data['category_slug'] = [];
            $blog_categories = json_decode($data['category'], TRUE);
            foreach($categories as $key2 => $single2){
                if(is_array($blog_categories)){
                    if(in_array($single2['id'], $blog_categories)){
                        $data['category_title'][] = $single2['title'];
                        $data['category_slug'][] = $single2['slug'];
                    }
                }else{
                    if($single2['id'] == $data['category']){
                        $data['category_title'][] = $single2['title'];
                        $data['category_slug'][] = $single2['slug'];
                    }
                }
            }
            $data['all_cats'] = implode(', ', $data['category_title']);
            $data['blog_classes'] = implode(', ', $data['category_slug']);
        }
        return $data;
    }

    public function current_admin($id = '')
    {
        $data = $this->query("SELECT blog.*
                                        FROM blog
                                        -- LEFT JOIN blog_categories ON blog_categories.id IN (SUBSTR(blog.category,1,length(blog.category)-1))
                                        WHERE blog.deleted_at IS NULL
                                        AND blog.id = '" . $id . "'
                                    ")->getRowArray();
        return $data;
    }

    public function cron(){
        $data = $this->query("SELECT blog.*, CONCAT(teachers.firstname, ' ', teachers.lastname) AS teach_name
                                FROM blog
                                LEFT JOIN teachers ON teachers.id = classes.teacher
                                WHERE blog.deleted_at IS NULL
                                AND blog.notification_sent = 0
                                LIMIT 1
                            ")->getRowArray();
        return $data;
    }
	public function add_gallery($page_id = 0, $gallery = array())
	{
		$response['success'] = FALSE;
		$db      = \Config\Database::connect();
		$builder = $db->table('blog_galleries');
		$builder->delete(['page_id' => $page_id]);
		if (count($gallery) > 0)		{
			$builder->insertBatch($gallery);
		}

        return $response;
	}
	public function add_gallery2($page_id = 0, $gallery2 = array())
	{
		$response['success'] = FALSE;
		$db      = \Config\Database::connect();
		$builder = $db->table('blog_galleries2');
		$builder->delete(['page_id' => $page_id]);
		if (count($gallery2) > 0)		{
			$builder->insertBatch($gallery2);
		}

		return $response;
	}
	public function add_gallery3($page_id = 0, $gallery3 = array())
	{
		$response['success'] = FALSE;
		$db      = \Config\Database::connect();
		$builder = $db->table('blog_galleries3');
		$builder->delete(['page_id' => $page_id]);
		if (count($gallery3) > 0){
			$builder->insertBatch($gallery3);
		}

        return $response;
	}
    function prev_next($id = 0)
	{
		$result = array('prev' => NULL, 'next' => NULL,);

		if($id != 0){
            $tmp = $this->query("SELECT * FROM blog WHERE deleted_at IS NULL ORDER BY published desc, updated_at desc")->getResultArray();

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

	protected function prepare_data(array $data)
	{
		return $data;
	}

}