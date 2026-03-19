<?php namespace App\Controllers;

use App\Models\BlogModel;
use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

class Blog extends Frontcontroller
{
	use ResponseTrait;

	public function __construct() {
		$this->model = model('BlogModel');
        $this->controller = 'blog';
	}

    public function index()
    {
        $data['menu'] = $this->menu;
        $data['footer'] = $this->footer;
		$data['settings'] = $this->settings;
        $data['controller'] = $this->controller;
        

        $data['current']['seo_title'] = 'Digitalizovano Nasledje Blog';
        $data['current']['seo_description'] = 'Digitalizovano Nasledje Blog';
        $data['current']['seo_keywords'] = 'Digitalizovano Nasledje Blog';

        $data['first_post'] = $this->model->all_posts(0, 1);
        $data['all_posts'] = $this->model->all_posts(1, 6);
        // $data['all_categories'] = $this->model->all_categories();

        $data['current']['slug'] = 'ALL';

		echo view('front/pages/blog_view', $data);
    }

    public function category($slug = '')
    {
        $BlogModel = new BlogModel(); 
        $data['menu'] = $this->menu;
        $data['footer'] = $this->footer;
		$data['settings'] = $this->settings;
        $data['controller'] = $this->controller;
        

        $data['current']['seo_title'] = $this->settings['site_name'] . ' Blog';
        $data['current']['seo_description'] = $this->settings['site_name'] . ' Blog';
        $data['current']['seo_keywords'] = $this->settings['site_name'] . ' Blog';
        $data['current']['slug'] = $slug;
        
        $category = $this->model->query("SELECT * FROM blog_categories WHERE slug = '" . $slug . "' ORDER BY sort asc")->getRowArray();
        $data['current']['hero_title'] = $category['title'];

        if($category != NULL){
            $data['posts'] = $BlogModel->where('status', 0)->like('category', $category['id'])->orderBy('created_at', 'desc')->paginate(12);
            $data['pagination'] = $BlogModel->pager;

            // $data['posts'] = $this->model->all_posts_category(0, 6, $category['id']);
            // $data['all_categories'] = $this->model->all_categories();

            return view('front/pages/blog_view', $data);
        }else{
            return redirect()->to('/404-page');
        }
    }

    public function slug($slug = '')
    {
        $data['menu'] = $this->menu;
        $data['footer'] = $this->footer;
		$data['settings'] = $this->settings;
        $data['controller'] = $this->controller;
        

		$data['current']  = $this->model->current($slug);
		// $data['related']  = $this->model->all_posts(0,2);
        if(isset($data['current']['gallery']) AND $data['current']['gallery'] != ''){
            $data['gallery'] = json_decode($data['current']['gallery'], true);
        }else{
            $data['gallery'] = $this->model->get_gallery($data['current']['id']);
        }

        $data['related']  = $this->model->all_posts_no_current(0, 5, $data['current']['id']);
        
        // $data['gallery2'] = $this->model->get_gallery2($data['current']['id']);
        // $data['gallery3'] = $this->model->get_gallery3($data['current']['id']);

        if($data['current'] != NULL){
            return view('front/blog/single_view', $data);
        }else{
            return redirect()->to('/404-page');
        }
    }

    public function load_more($start = 0)
    {
        // $request = service('request');
        // $data = $request->getPost();

        // echo '<pre>';
        // print_r($data);
        // die();

        // if($data['cat_slug'] != 'ALL'){
            // $category = $this->model->query("SELECT * FROM blog_categories WHERE slug = '" . $data['cat_slug'] . "' ORDER BY sort asc")->getRowArray();
            // if($category != NULL){
            //     $html['all_posts'] = $this->model->all_posts_category($data['start'], 6, $category['id']);
            // }else{
            //     $html['all_posts'] = [];
            // }
        // }else{
            $html['all_posts'] = $this->model->all_posts($start, 6);
        // }

        $html['all_categories'] = $this->model->all_categories();
        if(count($html['all_posts']) > 0){
            foreach($html['all_posts'] as $key => $single){
                $html['all_posts'][$key]['category_title'] = [];
                $html['all_posts'][$key]['category_slug'] = [];
                $blog_categories = json_decode($single['category'], TRUE);
                foreach($html['all_categories'] as $key2 => $single2){
                    if(is_array($blog_categories)){
                        if(in_array($single2['id'], $blog_categories)){
                            $html['all_posts'][$key]['category_title'][] = $single2['title'];
                            $html['all_posts'][$key]['category_slug'][] = $single2['slug'];
                        }
                    }else{
                        if($single2['id'] == $single['category']){
                            $html['all_posts'][$key]['category_title'][] = $single2['title'];
                            $html['all_posts'][$key]['category_slug'][] = $single2['slug'];
                        }
                    }
                }
                $html['all_posts'][$key]['all_cats'] = implode(', ', $html['all_posts'][$key]['category_title']);
                $html['all_posts'][$key]['all_slugs'] = implode(' ', $html['all_posts'][$key]['category_slug']);
            }
        }

        $response['count_all'] = $this->model->countAll();
        $response['show_more'] = count($html['all_posts']);
        $response['count_current'] = $response['show_more'] + $start;
        $response['html'] = view('front/blog/single_ajax_view', $html);

        return $this->respond($response);
    }
}