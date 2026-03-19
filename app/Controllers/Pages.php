<?php namespace App\Controllers;

use App\Models\DigitalizovanoNasledjeModel;
use App\Models\BlogModel;
use App\Models\NewsModel;
use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

class Pages extends Frontcontroller
{
	use ResponseTrait;

	public function __construct() {
		$this->model = model('PagesModel');
        $this->controller = 'pages';
	}

    public function index()
    {
        $BlogModel = new BlogModel(); 
        $DigitalizovanoNasledjeModel = new DigitalizovanoNasledjeModel();
        $data['menu'] = $this->menu;
        $data['footer_blog'] = $this->footer_blog;
        $data['footer'] = $this->footer;
        $data['logged_user'] = $this->user;
		$data['settings'] = $this->settings;
        $data['controller'] = $this->controller;

        // if(NULL === session("user_id")){
        //     return redirect()->to('/login');
        // }else{
        //     return redirect()->to('/travel_questionnaire');
        // }

        $data['current'] = $this->model->where(['template' => 'index'])->first();
        // echo '<pre>';
        // print_r($data['current']);
        // die();
        
        $data['sections'] = (isset($data['current']['sections']) AND $data['current']['sections'] != '') ? json_decode($data['current']['sections'], TRUE) : [];
        $data['additional'] = (isset($data['current']['additional']) AND $data['current']['additional'] != '') ? json_decode($data['current']['additional'], TRUE) : [];
        $data['all_posts'] = $BlogModel->all_posts(0, 3);
        $data['all_digitalizovano_nasledje'] = $DigitalizovanoNasledjeModel->all_digitalizovano_nasledje(0, 3);
        // $data['gallery'] = $this->model->get_gallery($data['current']['id']);

        echo view('front/pages/index_view', $data);
    }

    public function slug($slug = '')
    {
        $BlogModel = new BlogModel(); 
        $DigitalizovanoNasledjeModel = new DigitalizovanoNasledjeModel();
        // $pager = service('pager');
        $data['menu'] = $this->menu;
        $data['footer'] = $this->footer;
        $data['footer_blog'] = $this->footer_blog;
        $data['logged_user'] = $this->user;
		$data['settings'] = $this->settings;
        $data['controller'] = $this->controller;

		$data['current'] = $this->model->where(['slug' => $slug])->first();
        
        if(isset($data['current'])){
            $data['sections'] = (isset($data['current']['sections']) AND $data['current']['sections'] != '') ? json_decode($data['current']['sections'], TRUE) : [];
            $data['additional'] = (isset($data['current']['additional']) AND $data['current']['additional'] != '') ? json_decode($data['current']['additional'], TRUE) : [];
            $data['gallery'] = $this->model->get_gallery($data['current']['id']);

            if($data['current']['slug'] == 'media' OR $data['current']['slug'] == 'vesti'){
                // $data['all_posts'] = $BlogModel->all_posts(0, 9);
                $data['posts'] = $BlogModel->where('status', 0)->notLike('category', '%35%')->orderBy('created_at', 'desc')->paginate(12);
                $data['pagination'] = $BlogModel->pager;
            }
            if($data['current']['template'] == 'index'){
                $data['all_posts'] = $BlogModel->all_posts(0, 1);
            }
            
            if($data['current']['template'] == 'initiatives'){
                $data['posts'] = $DigitalizovanoNasledjeModel->where('status', 0)->orderBy('created_at', 'desc')->paginate(10);
                $data['pagination'] = $DigitalizovanoNasledjeModel->pager;
            }            
    
            return view('front/pages/' . $data['current']['template']. '_view', $data);
        }else{
            return redirect()->to('/404-page');
        }
    }
    public function read_single_member($id = 0)
    {
        $response['success'] = FALSE;
        if($id != 0){
            $member = $this->model->query("SELECT * FROM team WHERE id = " . $id . " AND deleted_at IS NULL")->getRowArray();
            if($member != NULL){
                $response['success'] = TRUE;
                $response['html'] = view('front/pages/who-team-popup-ajax_view', $member);
            }
        }

        return $this->respond($response);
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
                                                                    SELECT id, title, slug, description AS description, DATE_FORMAT(published, '%Y/%m/%d') AS published, CONCAT('" . base_url() . "media/', slug) AS link, content, 'Blog' as 'tip', 'blog_posts' as 'table'
                                                                    FROM blog
                                                                    WHERE content LIKE '%$keyword%' OR title LIKE '%$keyword%' OR slug LIKE '%$keyword%'

                                                                    UNION
                                                                    SELECT id, title, slug, hero_desc AS description, DATE_FORMAT(published, '%Y/%m/%d') AS published, CONCAT('" . base_url() . "services/', slug) AS link, content, 'Services' as 'tip', 'services' as 'table'
                                                                    FROM jets
                                                                    WHERE content LIKE '%$keyword%' OR title LIKE '%$keyword%' OR slug LIKE '%$keyword%'
                                                                    ")->getResultArray();

        return view('front/pages/search-results_veiw', $data);
    }
}