<?php namespace App\Controllers;

use App\Models\FormModel;
use App\Models\KonkursiAssigneeModel;
use App\Models\StripeModel;
use App\Models\EmailModel;
use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

// require 'vendor/autoload.php'; // If you're using Composer (recommended)
// Comment out the above line if not using Composer
// require("sendgrid-php/sendgrid-php.php");
// If not using Composer, uncomment the above line and
// download sendgrid-php.zip from the latest release here,
// replacing <PATH TO> with the path to the sendgrid-php.php file,
// which is included in the download:
// https://github.com/sendgrid/sendgrid-php/releases


class Register extends Frontcontroller
{
	use ResponseTrait;

	public function __construct() {
		// parent::__construct();
		$this->model = model('SubscribersModel');
	}
    public function index()
	{
        return view('form_view');
    }
    public function activate($created_at = NULL, $user_id = NULL)
    {
        $data['logged_user'] = $this->user;
		$data['settings'] = $this->settings;
        $data['menu'] = $this->menu;
        $data['footer'] = $this->footer;

        $subscriber = $this->model->where(['MD5(created_at)' => $created_at, 'MD5(id)' => $user_id, 'status' => 1])->first();

		if ($subscriber)
		{
			$subscriber['status'] = 2;
			$response['success'] = $this->model->save($subscriber);
			// echo $subscriber['firstname'] . ' ' . $subscriber['lastname'] . " Subscriber's Email is confirmed";
            $data['current'] = $subscriber;
            $data['current']['image'] = base_url() . 'images/classes1.jpg';
            $data['current']['seo_title'] = ' | Digitalizovano Nasledje';
            $data['current']['seo_description'] = 'Digitalizovano Nasledje ';
            $data['current']['seo_keywords'] = 'Digitalizovano Nasledje ';

            $data['current']['title'] = $subscriber['firstname'] . ", još jedan korak vas deli od uspešne registracije, naš tim će vam uskoro poslati email sa detaljima.";
            $data['current']['content'] = "Enjoy using and practicing on Digitalizovano Nasledje platform";
            $data['current']['button'] = '<a href="/classes" class="btn btn-tall btn-wide btn-border white-bg black" title="Classes">Classes</a>';
		}
		else
		{
            $data['current']['image'] = base_url() . 'images/classes1.jpg';
            $data['current']['seo_title'] = 'Email potvrda | Digitalizovano Nasledje';
            $data['current']['seo_description'] = 'Digitalizovano Nasledje Email potvrda';
            $data['current']['seo_keywords'] = 'Digitalizovano Nasledje Email potvrda';

            $data['current']['title'] = "Imamo problem da potvrdimo ili ste već potvrdili vašu email adresu.";
            $data['current']['content'] = "Ako vam je potrebna pomoć pri registraciji, molimo da posetite posaljite nam email na info@nasledje.rs";
            // $data['current']['button'] = '<a href="/classes" class="btn btn-tall btn-wide btn-border white-bg black" title="Contact Us">Kontakt</a>';
		}
        echo view('front/pages/message_view', $data);
    }
    public function thankyou()
    {

		$data['logged_user'] = $this->user;
		$data['settings'] = $this->settings;

        $data['current']['image'] = base_url() . 'images/classes1.jpg';
        $data['current']['seo_title'] = 'Thank you | Digitalizovano Nasledje';
        $data['current']['seo_description'] = 'Digitalizovano Nasledje Thank you';
        $data['current']['seo_keywords'] = 'Digitalizovano Nasledje Thank you';

        $data['current']['title'] = "Message Has Been Sent!";
        $data['current']['content'] = "Thank you for contacting our support. We will be in touch with you shortly.";
        $data['current']['button'] = '<a href="/" class="btn btn-tall btn-wide btn-border white-bg black" title="Homepage">Homepage</a>';

        echo view('front/pages/message_view', $data);
    }
    public function sendMail()
    {
		$validation =  \Config\Services::validation();
        $request = service('request');
        $data = $request->getPost();
        $email_model = model('EmailModel');

        $rules    = [
            'fullname'     => [
                'label'  => 'Name',
                'rules'  => 'required|min_length[2]',
            ],
            'email'     => [
                'label'  => 'Email',
                'rules'  => 'required|valid_email',
            ],
            // 'subject'     => [
            //     'label'  => 'Subject',
            //     'rules'  => 'required',
            // ],
            'message'     => [
                'label'  => 'Message',
                'rules'  => 'required|min_length[2]',
            ]
        ];
        $response['success'] = FALSE;

        $s1 = session('broj1');
        $s2 = session('broj2');
        $suma = (int)$s1 + (int)$s2;

        // echo '<pre>';
        // print_r($suma);
        // die();


        if($suma != $data['sum']){
            $error['success'] = FALSE;
            $error['json'] = [
                'sum' => "Saberite brojeve pravilno!",
                'broj1' => session('broj1'),
                'broj2' => session('broj2')
            ];
            return $this->respond($error);
        }

		$validation->reset();
		$validation->setRules($rules);
		if (!$validation->run($data)){
			$response['message'] = 'Vaša poruka nije poslata: <br /><br />' . implode('<br />', $validation->getErrors());
			$response['json'] = $validation->getErrors();
		}else{
            if($data['name'] == ''){
                // $to = $data['send_to'];
                $to = $this->settings['main_email'];
                $reply = $data['email'];
                $subject = 'Nasleđe - Poruka sa sajta od ' . $data['fullname'];
                $data = [
                    // 'type' => $data['form_type'],
                    'fullname' => $data['fullname'],
                    'email' => $data['email'],
                    // 'subject' => $data['subject'],
                    'message' => $data['message'],
                ];
                $template = 'front/email_templates/contact-form';
                $response = $email_model->send_template($to, $reply, $subject, $data, $template);
                $response['success'] = TRUE;
            }else{
                $response['spam'] = 'Naš anti-spam sisatem je blokirao slanje poruke. Molimo probajte bez autofill-a.';
            }
        }
        return $this->respond($response);
    }
    public function pokreni_inicijativu()
    {
		$validation =  \Config\Services::validation();
        $request = service('request');
        $data = $request->getPost();
        $email_model = model('EmailModel');

        $rules    = [
            'initiativename'     => [
                'label'  => 'Naziv inicijative',
                'rules'  => 'required|min_length[2]',
            ],
            'initiativedesc'     => [
                'label'  => 'Opis inicijative',
                'rules'  => 'required',
            ],
            'initiativegoal'     => [
                'label'  => 'Cilj inicijative',
                'rules'  => 'required',
            ],
            'contactname'     => [
                'label'  => 'Ime i prezime',
                'rules'  => 'required',
            ],
            'emailaddress'     => [
                'label'  => 'Email',
                'rules'  => 'required|valid_email',
            ],
            'phone'     => [
                'label'  => 'Telefon',
                'rules'  => 'required',
            ]
        ];
        $response['success'] = FALSE;

        $s1 = session('broj1');
        $s2 = session('broj2');
        $suma = (int)$s1 + (int)$s2;

        if($suma != $data['sum']){
            $error['success'] = FALSE;
            $error['json'] = [
                'sum' => "Saberite brojeve pravilno!",
                'broj1' => session('broj1'),
                'broj2' => session('broj2')
            ];
            return $this->respond($error);
        }

		$validation->reset();
		$validation->setRules($rules);
		if (!$validation->run($data)){
			$response['message'] = 'Vaš upit nije poslat: <br /><br />' . implode('<br />', $validation->getErrors());
			$response['json'] = $validation->getErrors();
		}else{
            // if($data['name'] == ''){
                // $to = $data['send_to'];
                $to = $this->settings['main_email'];
                $reply = $data['emailaddress'];
                $subject = 'Nasleđe - Upit za "Pokreni inicijativu" od ' . $data['contactname'];
                $data = [
                    'initiativename' => $data['initiativename'],
                    'initiativedesc' => $data['initiativedesc'],
                    'initiativegoal' => $data['initiativegoal'],
                    'contactname' => $data['contactname'],
                    'emailaddress' => $data['emailaddress'],
                    'phone' => $data['phone'],
                    'base_url' => base_url(),
                ];
                $template = 'front/email_templates/pokreni-inicijativu';
                $response = $email_model->send_template($to, $reply, $subject, $data, $template);
                $response['success'] = TRUE;
            // }else{
            //     $response['spam'] = 'Naš anti-spam sisatem je blokirao slanje poruke. Molimo probajte bez autofill-a.';
            // }
        }
        return $this->respond($response);
    }
    public function konkursi_application()
    {
        $KonkursiAssigneeModel = new KonkursiAssigneeModel();
		$validation =  \Config\Services::validation();
        $request = service('request');
        $data = $request->getPost();
        $email_model = new EmailModel();

		$rules = $KonkursiAssigneeModel->validationRules;
        $response['success'] = FALSE;

        // $s1 = session('broj1');
        // $s2 = session('broj2');
        // $suma = (int)$s1 + (int)$s2;

        // if($suma != $data['sum']){
        //     $error['success'] = FALSE;
        //     $error['json'] = [
        //         'sum' => "Saberite brojeve pravilno!",
        //         'broj1' => session('broj1'),
        //         'broj2' => session('broj2')
        //     ];
        //     return $this->respond($error);
        // }

		$validation->reset();
		$validation->setRules($rules);
		if (!$validation->run($data)){
			$response['message'] = 'Vaša aplikacija nije poslata: <br /><br />' . implode('<br />', $validation->getErrors());
			$response['json'] = $validation->getErrors();
		}else{
            $files = $this->request->getFiles();
			$response['files'] = $files;
            $path = ROOTPATH . 'public/uploads/konkursna_dokumentacija';
            $path2 = ROOTPATH . 'public/uploads/konkursna_dokumentacija/' . $data['user_id'];
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            if (!file_exists($path2)) {
                mkdir($path2, 0777, true);
            }

            // echo '<pre>';
            // print_r($files);
            // die();
            
			if (isset($files['application_doc']) AND $files['application_doc']->isValid()){
				$file = $files['application_doc'];
				$response['ClientExtension'] = $file->getClientExtension();
                if($response['ClientExtension'] != 'zip' AND $response['ClientExtension'] != 'doc' AND $response['ClientExtension'] != 'docx' AND $response['ClientExtension'] != 'pdf'){
                    return $this->respond(['success' => FALSE, 'extension' => $response['ClientExtension'], 'message' => 'Projektna dokumentacija mora biti u zip, doc, docx ili pdf formatu!']);
                }
				$name = 'Konkursna_dokumentacija_' . $data['konkurs_id'] . '_' . $data['user_id'] . '.' . $file->getClientExtension();
				$response['file'] = $file->move(ROOTPATH . 'public/uploads/konkursna_dokumentacija/' . $data['user_id'], $name);
				$data['application_doc'] = 'uploads/konkursna_dokumentacija/' . $data['user_id'] . '/' . $name;
			// }else{
            //     return $files['application_doc']->getErrorString();
            }
			if (isset($files['additional_doc']) AND $files['additional_doc']->isValid()){
				$file = $files['additional_doc'];
				$response['ClientExtension'] = $file->getClientExtension();
                if($response['ClientExtension'] != 'zip'){
                    // return $this->respond(['success' => FALSE, 'extension' => $response['ClientExtension'], 'message' => 'Dodatna dokumentacija mora biti u zip formatu!']);
                }
				$name = 'Dodatna_dokumentacija_' . $data['konkurs_id'] . '_' . $data['user_id'] . '.' . $file->getClientExtension();
				$file->move(ROOTPATH . 'public/uploads/konkursna_dokumentacija/' . $data['user_id'], $name);
				$data['additional_doc'] = 'uploads/konkursna_dokumentacija/' . $data['user_id'] . '/' . $name;
			// }else{
            //     return $files['application_doc']->getErrorString();
			}

            $response['success'] = $KonkursiAssigneeModel->save($data);

            // // admin email
            // $to = $this->settings['main_email'];
            // $reply = NULL;
            // $subject = 'Nasleđe - Konkurs prijava - ' . $data['user_name'];
            // $data = [
            //     'konkurs_title' => $data['konkurs_title'],
            //     'user_name' => $data['user_name'],
            //     'user_email' => $data['user_email'],
            //     'date' => date('d.m.Y. H:i'),
            //     'base_url' => base_url(),
            // ];
            // $template = 'front/email_templates/konkurs-aplikacija';
            // $response['admin_email'] = $email_model->send_template($to, $reply, $subject, $data, $template);

            // user email
            $to = $data['user_email'];
            $reply = $data['user_email'];
            $subject = 'Nasleđe - Potvrda primljene konkursne prijave';
            $data = [
                'konkurs_title' => $data['konkurs_title'],
                'user_name' => $data['user_name'],
                'user_email' => $data['user_email'],
                'date' => date('d.m.Y. H:i'),
                'base_url' => base_url(),
            ];
            $template = 'front/email_templates/konkurs-aplikacija-potvrda';
            $response['user_email'] = $email_model->send_template($to, $reply, $subject, $data, $template);
        }
        return $this->respond($response);
    }
    // prigovori
    public function validate_registration()
    {
		$validation =  \Config\Services::validation();
        $request = service('request');
        $data = $request->getPost();
        $email_model = model('EmailModel');

        $rules = $this->model->validationRules;
        $response['success'] = FALSE;

        $s1 = session('broj1');
        $s2 = session('broj2');
        $suma = (int)$s1 + (int)$s2;

        // echo '<pre>';
        // print_r($suma);
        // die();


        if($suma != $data['sum']){
            $error['success'] = FALSE;
            $error['json'] = [
                'sum' => "Saberite brojeve pravilno!",
                'broj1' => session('broj1'),
                'broj2' => session('broj2')
            ];
            return $this->respond($error);
        }

		$validation->reset();
		$validation->setRules($rules);
		if (!$validation->run($data)){
			$response['message'] = 'Vaša registracija nije poslata: <br /><br />' . implode('<br />', $validation->getErrors());
			$response['json'] = $validation->getErrors();
		}else{
            $save_data = [
                'firstname' => $data['firstname'],
                'lastname' => $data['lastname'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'password' => $data['password'],
            ];
            $response['user'] = $this->model->save($save_data);
            // if($data['name'] == ''){
                // $to = $data['send_to'];
                // ADMIN notification
                $to = $this->settings['main_email'];
                // $to = $this->settings['main_email'] . ', info@protok21.org.rs';
                $reply = $data['email'];
                $subject = 'Nasleđe - Registracija - ' . $data['firstname'] . ' ' . $data['lastname'];
                $data = [
                    'base_url' => base_url(),
                    'firstname' => $data['firstname'],
                    'lastname' => $data['lastname'],
                    'phone' => $data['phone'],
                    'email' => $data['email'],
                ];
                $template = 'front/email_templates/register-form';
                $response = $email_model->send_template($to, $reply, $subject, $data, $template);
                $response['success'] = TRUE;

                // USER verification
                $response['verification_email'] = $email_model->send_verification_link($this->model->getInsertID());
            // }else{
            //     $response['spam'] = 'Naš anti-spam sisatem je blokirao slanje poruke. Molimo probajte bez autofill-a.';
            // }
        }
        return $this->respond($response);
    }
    public function validate_newsletter()
    {
        $NewsletterModel = model('NewsletterModel');
        $validation =  \Config\Services::validation();
        $request = service('request');
        $data = $request->getPost();

        $rules = [
            'email'     => [
                'label'  => 'Email',
                'rules'  => 'required|valid_email|is_unique[newsletter.email]',
                'errors' => [
                    'required' => 'Email field is required',
                    'valid_email' => 'Please enter valid email address.',
                    'is_unique' => 'This email address already exist in out list.',
                ],
            ]
        ];
        $response['success'] = FALSE;

		$validation->reset();
		$validation->setRules($rules);

		if (!$validation->run($data)){
			// $response['message'] = 'Vaša poruka nije poslata';
			$response['json'] = $validation->getErrors();
		}else{
            if($data['name'] == ''){
                $response['success'] = $NewsletterModel->save(['email' => $data['email']]);
            }else{
                $response['message'] = 'Vaša poruka nije poslata';
            }
        }

        return $this->respond($response);
	}
    public function sendQuote()
    {
		$validation =  \Config\Services::validation();
        $request = service('request');
        $data = $request->getPost();
        $NewsletterModel = model('NewsletterModel');
        $email_model = model('EmailModel');
        $response['success'] = FALSE;

		$validation->reset();
		$validation->setRules($NewsletterModel->validationRules);
		if (!$validation->run($data)){
			$response['message'] = 'Your request is not sent: ' . implode('<br />', $validation->getErrors());
			$response['json'] = $validation->getErrors();
		}else{
            $email_exist = $this->model->query("SELECT * FROM newsletter WHERE email = '" . $data['email'] . "'")->getResultArray();
            if(count($email_exist) == 0){
                $response['newsletter_save'] = $NewsletterModel->save(['email' => $data['email']]);
            }else{
                $response['newsletter_save'] = 'Already exist';
            };
            if($data['name'] == ''){
                $to = $data['email'];
                // $reply = $data['email'];
                $subject = "Digitalizovano Nasledje - Requst a quote from " . $data['email'];
                $data = [
                    'url' => 'https:/Digitalizovano Nasledje.Digitalizovano Nasledje.agency/images/demo-pdf.pdf',
                ];
                $template = 'front/email_templates/quote-form';
                $attachment = '/images/demo-pdf.pdf';
                $response['success'] = $email_model->send_template($to, NULL, $subject, $data, $template, $attachment);
            }else{
                $response['success'] = TRUE;
            }
        }
        return $this->respond($response);
    }
    public function check_email()
	{
        $PollModel = model('PollModel');
        $request = service('request');
        $data = $request->getPost();
        $check_email = $PollModel->where(['email' => $data['email']])->first();

        if($check_email == NULL){
            $response['success'] = TRUE;
        }else{
            $response['success'] = FALSE;
        }
        echo json_encode($response);
    }
    public function save_poll()
	{
		$validation =  \Config\Services::validation();
        $request = service('request');
        $data = $request->getPost();
        $PollModel = model('PollModel');
        $email_model = model('EmailModel');
        $response['success'] = FALSE;

		$validation->reset();
		$validation->setRules($PollModel->validationRules);
		if (!$validation->run($data)){
			$response['message'] = 'Your request is not sent: ' . implode('<br />', $validation->getErrors());
			$response['json'] = $validation->getErrors();
		}else{
            $check_email = $PollModel->where(['email' => $data['email']])->first();

            if($check_email != NULL){
                $response['message'] = 'You already finished this survey';
                echo json_encode($response);
                return;
            }
            if(
                $data['email'] != '' AND
                $data['question1'] != '' AND
                $data['question2'] != '' AND
                $data['question3'] != '' AND
                $data['question4'] != '' AND
                $data['question5'] != '' AND
                $data['question6'] != '' AND
                $data['question7'] != '' AND
                $data['question8'] != ''
            ){
                $response['success'] = $PollModel->save($data);

                $to = 'memberservices@theposhjets.com';
                // $to = $data['email'];
                // $reply = $data['email'];
                $subject = "Digitalizovano Nasledje - Member Experience Poll";
                $template = 'front/email_templates/poll-form';
                $response['email_success'] = $email_model->send_template($to, NULL, $subject, $data, $template);

                // STANDARD FOLLOW UP EMAIL
                $to = $data['email'];
                $reply = $this->settings['main_email'];
                $subject = 'Welcome to the Nasleđe';
                $data = [
                    'base_url' => base_url(),
                    'fullname' => "",
                ];
                $template = 'front/email_templates/welcome-form';
                $response = $email_model->send_template($to, $reply, $subject, $data, $template);
            }
        }
        return $this->respond($response);

	}
    public function referrals_save()
	{
		$validation = \Config\Services::validation();
        $request = service('request');
        $data = $request->getPost();
        $ReferralsModel = model('ReferralsModel');
        $email_model = model('EmailModel');
        $response['success'] = FALSE;

		$validation->reset();
		$validation->setRules($ReferralsModel->validationRules);
		if (!$validation->run($data)){
			$response['message'] = 'Your request is not sent: ' . implode('<br />', $validation->getErrors());
			$response['json'] = $validation->getErrors();
		}else{
            $response['success'] = $ReferralsModel->save($data);

            $email_data = [
                'your_fullname' => $data['your_fullname'] == '' ? '/' : $data['your_fullname'],
                'your_email'    => $data['your_email'] == '' ? '/' : $data['your_email'],
                'fullname1'     => $data['fullname1'] == '' ? '/' : $data['fullname1'],
                'email1'        => $data['email1'] == '' ? '/' : $data['email1'],
                'phone1'        => $data['phone1'] == '' ? '/' : $data['phone1'],
                'fullname2'     => $data['fullname2'] == '' ? '/' : $data['fullname2'],
                'email2'        => $data['email2'] == '' ? '/' : $data['email2'],
                'phone2'        => $data['phone2'] == '' ? '/' : $data['phone2'],
                'fullname3'     => $data['fullname3'] == '' ? '/' : $data['fullname3'],
                'email3'        => $data['email3'] == '' ? '/' : $data['email3'],
                'phone3'        => $data['phone3'] == '' ? '/' : $data['phone3']
            ];
            // $to = 'kekacbreee@gmail.com';
            $to = 'cathleen.brustuen@theposhjets.com';
            // $to = $data['email'];
            // $reply = $data['email'];
            $subject = "Digitalizovano Nasledje - Referrals Form";
            $template = 'front/email_templates/referrals-form';
            $response['email_success'] = $email_model->send_template($to, NULL, $subject, $email_data, $template);
        }
        return $this->respond($response);

	}
    public function test_email(){
        $email_model = model('EmailModel');

        $emailService = \Config\Services::email();
        $emailService->setTo('kekacbreee@gmail.com');
        $emailService->setFrom('administrator@nasledje.rs', 'Digitalizovano Nasledje - TEST Subject');
        $emailService->setSubject('Digitalizovano Nasledje - TEST Subject');
        $emailService->setMessage('Digitalizovano Nasledje - TEST Subject Message');

        if($emailService->send()){
            echo 'SUCCESS';
        }else{
            print_r($emailService->printDebugger(['headers']));
        }
        echo '<br><br>';
        var_dump($emailService->printDebugger());
    }
    public function test_sendgrid_email(){

        $email = new \SendGrid\Mail\Mail(); 
        $email->setFrom("hello@Digitalizovano Nasledje.agency", "Nasleđe");
        $email->setSubject("Nasleđe - TEST Subject");
        $email->addTo("kekacbreee@gmail.com", "kekacbre");
        $email->addContent("text/plain", "and easy to do anywhere, even with PHP");
        $email->addContent(
            "text/html", "<strong>and easy to do anywhere, even with PHP</strong>"
        );
        $sendgrid = new \SendGrid($_ENV['SENDGRID_API_KEY']);
        try {
            $response = $sendgrid->send($email);
            echo '<pre>';
            print $response->statusCode() . "\n";
            print_r($response->headers());
            print $response->body() . "\n";
        } catch (Exception $e) {
            echo 'Caught exception: '. $e->getMessage() ."\n";
        }
    }
    public function create_sum_numbers(){
        return json_encode(create_session_nums());
    }
}