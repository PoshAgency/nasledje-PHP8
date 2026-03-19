<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

// require $_SERVER['DOCUMENT_ROOT'] . '../vendor/autoload.php';

class Admincontroller extends \App\Controllers\BaseController
{
	public $admin;
	public function __construct() {
		$model = model('TeachersModel');
		$this->admin = $model->where(['id' => session("admin")])->first();
		$settingsModel = model('SettingsModel');
		$this->settings = $settingsModel->where(['id' => 1])->first();

        $session = \Config\Services::session();
        if(!isset($_SESSION['per_page']) OR $_SESSION['per_page'] < 25){
            $session->set('per_page', 25);
        }

        if(!$this->admin){
            return redirect()->to('admin/login');
        }
        helper("admin");
	}
    public function index()
    {
        echo 'ADMINCONTROLLER: ';
    }
    public function get_single($table = NULL, $id = 0)
    {
        $response['success'] = FALSE;
		$currentModel = model($table . 'Model');
        $response['data'] = $currentModel->where(['id' => $id])->first();
        if(!empty($response['data'])){
            $response['success'] = TRUE;
        }
        return $this->respond($response);
    }

    public function get_pages()
    {
        $response['success'] = FALSE;
		$pagesModel = model('PagesModel');
        $pages = $pagesModel->findAll();

        $response['pages'] = "";
        if(!empty($pages)){
            foreach($pages as $single){
                $response['pages'] .= '<a href="javascript:;" class="d-block close" onclick="choose_page($(this))" data-title="' . $single['title'] . '" data-url="/' . $single['slug'] . '" title="">' . $single['title'] . '</a>';
            }
            $response['success'] = TRUE;
        }
        return $this->respond($response);
    }
    public function ajax_save_order()
	{
        $data = $this->request->getPost();
		$current_order = json_decode($data['current_order'], TRUE);
		$table = $data['table'];

		$result['success'] = FALSE;
		$result['post'] = $data;
		$result['table'] = $table;
		$result['current_order'] = $current_order;
		$result['success'] = $this->parent_sort($table, $current_order);

        return $this->respond($result);
	}
	function parent_sort($table = '', $children = array(), $parent = NULL)
	{
        $MenuItemsModel = model('MenuItemsModel');
		if (isset($children) AND count($children) > 0) {
			foreach ($children as $key => $single) {
                $sort_order = $MenuItemsModel->save(['id' => $single['id'], 'parent' => $parent, 'sort' => $key]);

				// $edit_id = $this->common_model->insert_data($table, array());
				if (isset($single['children']) AND count($single['children']) > 0) {
					$this->parent_sort($table, $single['children'], $single['id']);
				}
			}
			$result = TRUE;
		}
		/*echo '<pre>';
		print_r($result);
		die();*/
		return $result;
	}

	public function upload()
	{
        $files = $this->request->getFiles();
        $file = $files['video'];

		if(!empty($file)){
        	$file_name   		=   $file->getName();
            $file_extension     =   $file->guessExtension();
            $allowed_extension  =   array('mp4', 'avi');

            if(in_array($file_extension,$allowed_extension)){
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'public/uploads/videos', $name);
				$data['uploaded_video'] = 'uploads/videos/' . $name;
                echo $data['uploaded_video'];

            }else{
            	echo 'Please upload valid file';
            }
        }
	}

	public function uploadBase64()
	{
        $data = $this->request->getPost();

        $response['success'] = FALSE;
		if(is_base64_encoded($data['image'])){
            $uploaded_file = base64_to_jpeg($data['image'], 'uploads/newImage_123.jpg');

            if($uploaded_file){
                $response['success'] = TRUE;
                $file = new \CodeIgniter\Files\File($uploaded_file);
                $file_name   		=   $file->getBasename();
                $file_extension     =   $file->guessExtension();
                $allowed_extension  =   array('jpg', 'png');

                if(in_array($file_extension,$allowed_extension)){
                    $name = $file->getRandomName();
                    if (!file_exists(ROOTPATH . 'public/uploads/videos/thumbnails')) {
                        mkdir(ROOTPATH . 'public/uploads/videos/thumbnails', 0777, true);
                    }
                    $file->move(ROOTPATH . 'public/uploads/videos/thumbnails', $name);
                    // \Config\Services::image()
                    // ->withFile(ROOTPATH . 'public/uploads/videos/thumbnails/' . $name)
                    // // ->resize(1000, 562, true, 'width')
                    // ->save(ROOTPATH . 'public/uploads/videos/thumbnails/' . $name, 50);

                    $response['uploaded_thumb'] = 'uploads/videos/thumbnails/' . $name;
                }else{
                    $response['msg'] = 'Please upload valid file';
                }
            }
        }

        return $this->respond($response);
	}

	public function video_thumbnail()
	{
        $data = $this->request->getPost();
        $video_path = $data['video'];

        $video['video_path'] = $video_path;

        $tmp1 = $_SERVER['DOCUMENT_ROOT'] . 'uploads/videos/test-thumbnail1.jpg';
        $video['exec'] = shell_exec("ffmpeg -ss 00:00:20 -i " . str_replace("\\","/" , $video_path ) . " -an -r 1 -vframes 1 -y -vsync vfr -filter:v scale=1280:720,crop=1280:720 " . str_replace("\\","/" , $tmp1));

        $file1 = new \CodeIgniter\Files\File($tmp1);
        $name1 = $file1->getRandomName();
        $file1->move(ROOTPATH . 'public/uploads/videos/thumbnails', $name1);

        $video['success'] = TRUE;
        $video['video'][1] = '/uploads/videos/thumbnails/' . $name1;

        //////////////////////////VIDEO PREVIEW///////////////////////////////
        $dur = shell_exec("ffprobe -v error -show_entries format=duration -of default=noprint_wrappers=1:nokey=1 '$video_path'");
        $seconds = round($dur);

        $path_clip = './uploads/videos/video_preview/';
        shell_exec("ffmpeg -i '$video_path' -an -ss 00:00:20 -t 10 -vf 'scale=640:360' -y $path_clip/preview_new.mp4");

        $file_preview = "$path_clip/preview_new.mp4";
        $file_preview1 = new \CodeIgniter\Files\File($file_preview);
        $file_preview_name1 = $file_preview1->getRandomName();
        $file_preview1->move(ROOTPATH . 'public/uploads/videos/video_preview', $file_preview_name1);
        $video['video_preview'] = '/uploads/videos/video_preview/' . $file_preview_name1;
        $video['duration'] = $seconds;
        /////////////////////////////////////////////////////////////////////

        return $this->respond($video);
	}

    public function ajax_delete($table = 'Pages', $record_id = 0)
    {
        if($table == 'konkursi_izvestaji'){ $table = 'KonkursiIzvestaji'; }
        if($table == 'initiatives_authors'){ $table = 'InitiativesAuthors'; }
        if($table == 'digitalizovano_nasledje'){ $table = 'DigitalizovanoNasledje'; }

        $currentModel = model($table . 'Model');

		if ($record_id > 0){
			$response['success'] = $currentModel->delete(['id' => $record_id]);
		}
        return $this->respond($response);
    }

    public function model_delete($model = 'KonkursiIzvestajiModel', $record_id = 0)
    {
        $model = model($model);
		if ($record_id > 0){
			$response['success'] = $model->delete(['id' => $record_id]);
		}
        return $this->respond($response);
    }

    public function ajax_approve($table = 'subscribers', $record_id = 0, $status = 0)
    {
        $Model = model(ucfirst($table) . 'Model');

		if ($record_id > 0){
            $response['success'] = $Model->update($record_id, ['status' => $status]);
			$response['errors'] = $Model->errors();
			$response['model'] = ucfirst($table) . 'Model';
            return $this->respond($response);
		}else{
            
        }
    }

    public function set_per_page($per_page)
    {
        $session = \Config\Services::session();
        $session->set('per_page', $per_page);

        return $this->respond(session('per_page'));
    }
}