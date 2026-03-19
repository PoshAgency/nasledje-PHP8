<?php namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

class Services extends Frontcontroller
{
	use ResponseTrait;

	public function __construct() {
		parent::__construct();
		$this->model = model('ServicesModel');
        $this->controller = 'services';
	}

    public function index()
    {
        $BlogModel = model('BlogModel');
        $data['menu'] = $this->menu;
        $data['footer'] = $this->footer;
        $data['logged_user'] = $this->user;
		$data['settings'] = $this->settings;
        $data['controller'] = $this->controller;

        // if(NULL === session("user_id")){
        //     return redirect()->to('/login');
        // }else{
        //     return redirect()->to('/travel_questionnaire');
        // }

        $data['current'] = $this->model->where(['template' => 'services-group'])->first();
        $data['sections'] = $this->model->query("SELECT * FROM services_sections WHERE deleted_at IS NULL AND services_id = " . $data['current']['id'] . "")->getResultArray();
        // $data['goals'] = $this->model->query("SELECT * FROM services_goals WHERE deleted_at IS NULL AND services_id = " . $data['current']['id'] . "")->getResultArray();
        $data['blog'] = $BlogModel->all_posts(0, 2);

        // echo '<pre>';
        // print_r($data['sections']);
        // die();
        echo view('front/services/index_view', $data);
    }

    public function slug($slug = '')
    {
        $data['menu'] = $this->menu;
        $data['footer'] = $this->footer;
        $data['logged_user'] = $this->user;
		$data['settings'] = $this->settings;
        $data['controller'] = $this->controller;

        // if(NULL === session("user_id")){
        //     return redirect()->to('/login');
        // }else{
        //     return redirect()->to('/travel_questionnaire');
        // }

		$data['current'] = $this->model->where(['slug' => $slug])->first();

        if($data['current'] != NULL){
            if(isset($data['current']['template']) AND $data['current']['template'] != ''){
                $data['sections'] = $this->model->query("SELECT * FROM services_sections WHERE deleted_at IS NULL AND services_id = " . $data['current']['id'] . " ORDER BY sort asc")->getResultArray();
                // $data['goals'] = $this->model->query("SELECT * FROM services_goals WHERE deleted_at IS NULL AND services_id = " . $data['current']['id'] . "")->getResultArray();
                // $data['team'] = $this->model->query("SELECT * FROM team WHERE deleted_at IS NULL")->getResultArray();

                // $data['prev_next'] = $this->model->prev_next($data['current']['id']);

                return view('front/services/' . $data['current']['template']. '_view', $data);
            }else{
                $data['current']['seo_title'] = $this->settings['site_name'] . '404';
                $data['current']['seo_description'] = $this->settings['site_name'] . '404';
                $data['current']['seo_keywords'] = $this->settings['site_name'] . '404';

                return redirect()->to('/404-page');
            }
        }else{
            $data['current']['seo_title'] = $this->settings['site_name'] . '404';
            $data['current']['seo_description'] = $this->settings['site_name'] . '404';
            $data['current']['seo_keywords'] = $this->settings['site_name'] . '404';

            return redirect()->to('/404-page');
        }

    }
    public function search()
    {
        $request = service('request');
        $post = $request->getPost();

        $keyword = $post['search_string'];
		$data['keyword'] = $keyword;
		$data['search_results'] = $this->model->query("SELECT id, title, slug, hero_desc AS description, DATE_FORMAT(published, '%Y/%m/%d') AS published,
                                                                    CONCAT('" . base_url() . "', slug) AS link, content, 'Page' as 'tip', 'content' as 'table'
                                                                    FROM content
                                                                    WHERE content LIKE '%$keyword%' OR title LIKE '%$keyword%'

                                                                    UNION
                                                                    SELECT id, title, slug, description AS description, DATE_FORMAT(published, '%Y/%m/%d') AS published, CONCAT('" . base_url() . "media/', slug) AS link, content, 'Blog' as 'tip', 'blog_posts' as 'table' FROM blog_posts
                                                                    WHERE content LIKE '%$keyword%' OR title LIKE '%$keyword%' OR slug LIKE '%$keyword%'

                                                                    UNION
                                                                    SELECT id, title, slug, hero_desc AS description, DATE_FORMAT(published, '%Y/%m/%d') AS published, CONCAT('" . base_url() . "services/', slug) AS link, content, 'Services' as 'tip', 'services' as 'table' FROM services
                                                                    WHERE content LIKE '%$keyword%' OR title LIKE '%$keyword%' OR slug LIKE '%$keyword%'
                                                                    ")->getResultArray();

        return view('front/services/search-results_veiw', $data);

    }
}