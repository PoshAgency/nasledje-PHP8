<?php 

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\RequestInterface;
use Psr\Log\LoggerInterface;

class Frontcontroller extends BaseController
{
    public function search_airport()
	{
		$subscribersModel = model('SubscribersModel');
		$data = $this->request->getPost();
		$serachterm = $data['keyword'];

		$result['success'] = TRUE;
		$search_query = "";
		if ($serachterm <> '') {
			//$search_query = " HAVING t1.title LIKE '%first%' ";
			$search_query .= " HAVING t1.title LIKE '%" . $serachterm . "%' ";
		}

		$result['airports'] = $subscribersModel->query("SELECT id, ident, municipality, iata_code, name
                                                            FROM airports
                                                            WHERE ident LIKE '%" . $serachterm . "%'
                                                            OR municipality LIKE '%" . $serachterm . "%'
                                                            OR iata_code LIKE '%" . $serachterm . "%'
                                                            OR name LIKE '%" . $serachterm . "%'
                                                            ")->getResultArray();
		$result['html'] = view('admin/templates/ajax_airports_view', $result);
		// $result['post'] = $this->input->post();
		// echo '<pre>';
        // print_r($result['airports']);
		// echo '</pre>';
		// echo '<br>';
		// echo $serachterm;
		// echo '<br>';
        // echo $result['html'];
		return $this->respond($result);
	}

    public function sendMail() {

        $email = new \Config\Email();
        $request = service('request');
        $data = $request->getPost();

        $to = $data['mailTo'];
        $subject = $data['subject'];
        $message = $data['message'];

        $email = \Config\Services::email();

        $email->setTo($email->SMTPUser);
        $email->setFrom('info@kaxlifestyle.com', 'Confirm Registration');
        // $email->setBCC('kekacbreee@gmail.com');

        $email->setSubject($subject);
        $email->setMessage($message);

        if ($email->send()){
            echo 'Email successfully sent';
        }else{
            $data = $email->printDebugger(['headers']);
            print_r($data);
        }
    }

    public function get_id_from_slug($table, $slug = 0)
	{
        $currentModel = model($table . 'Model');
		$response = $currentModel->where(['slug' => $slug])->first();

        return $response['id'];
	}
    public function check_sess_numbers()
    {
        $response['broj1'] = session('broj1');
        $response['broj2'] = session('broj2');

		return $this->respond($response);
    }

    public function teacher_info($id = 0)
    {
        $TeachersModel = model('TeachersModel');
        if($id != 0){
            $response = $TeachersModel->query("SELECT * FROM teachers WHERE deleted_at IS NULL AND id = " . $id . "")->getFirstRow('array');
        }else{
            $response = NULL;
        }

        return $response;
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

    public function ajax_delete($table = NULL, $record_id = 0)
    {
		if($table != NULL){
            $currentModel = model($table . 'Model');
            if ($record_id > 0){
                $response['success'] = $currentModel->delete($record_id);
            }
        }else{
            $response = [];
        }
        return $this->respond($response);
    }

	public function video_thumbnail()
	{
        $data = $this->request->getPost();
        $video_path = $data['video'];

        $video['video_path'] = $video_path;

        $tmp1 = $_SERVER['DOCUMENT_ROOT'] . 'uploads/videos/test-thumbnail1.jpg';
        $video['exec'] = exec("ffmpeg -ss 00:00:20 -i " . str_replace("\\","/" , $video_path ) . " -an -r 1 -vframes 1 -y -vsync vfr -filter:v scale=1280:720,crop=1280:720 " . str_replace("\\","/" , $tmp1));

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

    public function index()
    {
		echo '<pre>';
		print_r($this->main_menu);
    }
}