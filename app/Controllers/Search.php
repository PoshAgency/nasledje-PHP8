<?php namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

class Search extends Frontcontroller
{
	use ResponseTrait;

	public function __construct() {
		parent::__construct();
		$this->model = model('PagesModel');
        $this->controller = 'blog';
	}

    public function index()
    {
        $request = service('request');
        $data = $request->getGet();

        $data['menu'] = $this->menu;
        $data['footer'] = $this->footer;
        $data['footer_blog'] = $this->footer_blog;
		$data['settings'] = $this->settings;

        $data['current']['seo_title'] = 'Digitalizovano Nasledje Search';
        $data['current']['seo_description'] = 'Digitalizovano Nasledje Search';
        $data['current']['seo_keywords'] = 'Digitalizovano Nasledje Search';

        $keyword = isset($data['search_string']) ? $data['search_string'] : '';
		$data['keyword'] = $keyword;
		$data['search_results']  = $this->model->query("SELECT title, slug, content, description, DATE_FORMAT(created_at, '%Y/%m/%d') AS date,
                                                                CONCAT('" . base_url() . "/', slug) AS link, 'Stranica' as 'type', '' AS target
                                                                FROM pages
                                                                WHERE (description LIKE '%$keyword%' OR title LIKE '%$keyword%' OR content LIKE '%$keyword%' OR content LIKE '%$keyword%')
                                                                AND template != 'blog' 
                                                                AND template != 'location'
                                                        UNION
                                                        SELECT title, slug, content, description, DATE_FORMAT(created_at, '%Y/%m/%d') AS date, 
                                                                CONCAT('" . base_url() . "/medija/', slug) AS link, 'Medija' as 'type', '' AS target
                                                                FROM blog
                                                                WHERE description LIKE '%$keyword%' OR title LIKE '%$keyword%' OR content LIKE '%$keyword%' OR content LIKE '%$keyword%'
                                                        UNION
                                                        SELECT title, slug, address AS content, maps_url as description, DATE_FORMAT(created_at, '%Y/%m/%d') AS date, 
                                                                maps_url AS link, 'Lokacije' as 'type', 'target=\'_blank\'' AS target
                                                                FROM locations
                                                                WHERE maps_url LIKE '%$keyword%' OR title LIKE '%$keyword%' OR address LIKE '%$keyword%'
                                                        ORDER BY date desc
                                                        ")->getResultArray();

		echo view('front/pages/search-results_view', $data);
    }

    public function load_more()
    {
        $request = service('request');
        $data = $request->getPost();

        // echo '<pre>';
        // print_r($data);
        // die();

        if($data['cat_slug'] != 'ALL'){
            $category = $this->model->query("SELECT * FROM blog_categories WHERE slug = '" . $data['cat_slug'] . "' ORDER BY sort asc")->getRowArray();
            if($category != NULL){
                $html['all_posts'] = $this->model->all_posts_category($data['start'], 8, $category['id']);
            }else{
                $html['all_posts'] = [];
            }
        }else{
            $html['all_posts'] = $this->model->all_posts($data['start'], 8);
        }

        $response['show_more'] = count($html['all_posts']);
        $response['html'] = view('front/newsroom/single_ajax_view', $html);

        return $this->respond($response);
    }
}