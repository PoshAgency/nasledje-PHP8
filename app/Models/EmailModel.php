<?php namespace App\Models;

use CodeIgniter\Model;
use App\Models\SubscribersModel;

class EmailModel extends Model
{
	public function send_email($data = NULL){

        /* require("sendgrid-php/sendgrid-php.php");

        $email = new \SendGrid\Mail\Mail(); 
        $email->setFrom("hello@Digitalizovano Nasledje.agency", "Nasleđe");
        $email->setSubject($data['subject']);
        $email->addTo($data['email']);
        $email->addContent("text/html", $data['message']);
        $sendgrid = new \SendGrid($_ENV['SENDGRID_API_KEY']);
        try {
            $data = $sendgrid->send($email);
            $response['success'] = TRUE;
            // echo '<pre>';
            // print $response->statusCode() . "\n";
            // print_r($response->headers());
            // print $response->body() . "\n";
        } catch (Exception $e) {
            $response['error'] = $e->getMessage();
        } */


        $emailService = \Config\Services::email();
        $emailService->setTo($data['to']);
        // $emailService->setTo($data['email']);
        $emailService->setFrom('administrator@nasledje.rs', 'Nasleđe - ' . $data['subject']);
        // $emailService->setFrom('Administrator@protok21.org.rs', 'Nasleđe - ' . $data['subject']);
        // $emailService->setBCC('kekacbreee@gmail.com');
        $emailService->setSubject($data['subject'] . ' - Nasleđe');
        $emailService->setMessage($data['message']);

        if($emailService->send()){
            $response['msg'] = 'Email successfully sent';
            $response['success'] = TRUE;
        }else{
            $response['success'] = FALSE;
            $response['msg'] = $emailService->printDebugger(['headers']);
            // print_r($response);
        }
        return $response;
    }
	public function send_verification_link($user_id = NULL)
	{
        $parser = \Config\Services::parser();
        $response['success'] = FALSE;
		$subscribers_model = new SubscribersModel();
		$subscriber = $subscribers_model->where(['id' => $user_id])->first();
		if (!$subscriber)
		{
			$response['message'] = 'No such subscriber.';
			return $response;
		}
        $data = [
            'base_url'   => base_url(),
            'firstname'   => $subscriber['firstname'],
            'verification_link' => base_url() .'/register/activate/' . md5($subscriber['created_at']) . '/' . md5($subscriber['id'])
        ];

        $msg = $parser->setData($data)->render('front/email_templates/email-confirm');

        $emailService = \Config\Services::email();
        $emailService->setTo($subscriber['email']);
        $emailService->setFrom('administrator@nasledje.rs', 'Nasleđe');
        // $emailService->setFrom('Administrator@protok21.org.rs', 'Nasleđe');
        // $emailService->setBCC('kekacbreee@gmail.com');

        $emailService->setSubject('Nasleđe - Potvrda emaila');
        $emailService->setMessage($msg);

        if ($emailService->send()){
            $response['success'] = TRUE;
			$subscriber['status'] = 1;
			$subscribers_model->save($subscriber);
        }else{
            //$data = $emailService->printDebugger(['headers']);
            //$data = $emailService->printDebugger(['subject']);
            //$data = $emailService->printDebugger(['body']);
            //print_r($data);
			$response['message'] = 'Email nije poslat.';
        }
		return $response;
	}
	public function send_approved_msg($user_id = NULL)
	{
        $parser = \Config\Services::parser();
        $response['success'] = FALSE;
		$subscribers_model = new SubscribersModel();
		$subscriber = $subscribers_model->where(['id' => $user_id])->first();
		if (!$subscriber)
		{
			$response['message'] = 'No such subscriber.';
			return $response;
		}
        $data = [
            'base_url'   => base_url(),
            'firstname'   => $subscriber['firstname'],
        ];

        $msg = $parser->setData($data)->render('front/email_templates/email-aproved');

        $emailService = \Config\Services::email();
        $emailService->setTo($subscriber['email']);
        $emailService->setFrom('administrator@nasledje.rs', 'Nasleđe');
        // $emailService->setFrom('Administrator@protok21.org.rs', 'Nasleđe');
        $emailService->setBCC('kekacbreee@gmail.com');

        $emailService->setSubject('Nasleđe - Potvrda emaila');
        $emailService->setMessage($msg);

        if ($emailService->send()){
            $response['success'] = TRUE;
			$subscriber['status'] = 1;
			$subscribers_model->save($subscriber);
        }else{
            //$data = $emailService->printDebugger(['headers']);
            //$data = $emailService->printDebugger(['subject']);
            //$data = $emailService->printDebugger(['body']);
            //print_r($data);
			$response['message'] = 'Email nije poslat.';
        }
		return $response;
	}
	public function send_template($to, $reply = FALSE, $subject = "", $template_data = NULL, $template = NULL, $attachment = NULL)
	{
        // require("sendgrid-php/sendgrid-php.php");

        // $email = new \SendGrid\Mail\Mail(); 
        $parser = \Config\Services::parser();
        $emailService = \Config\Services::email();

        $response['success'] = FALSE;
        $msg = $parser->setData($template_data)->render($template);

        $emailService->setTo($to);
        $emailService->setFrom('administrator@nasledje.rs', 'Nasleđe');
        // $emailService->setFrom('Administrator@protok21.org.rs', 'Nasleđe');
        if($reply){
            $emailService->setReplyTo($reply);
        }
        if($attachment){
            $emailService->attach($attachment);
        }
        // $emailService->setBCC('kekacbreee@gmail.com');

        $emailService->setSubject($subject);
        $emailService->setMessage($msg);

        if($emailService->send()){
            $response['success'] = TRUE;
        }else{
            $response['message'] = "Problem sending email, please try again";
            $response['msg'] = $emailService->printDebugger(['headers']);
        }

        // $email->setFrom("hello@Digitalizovano Nasledje.agency", "Nasleđe");
        // $email->setSubject($subject);
        // $email->addTo($to);
        // $email->addContent("text/html", $msg);
        // $sendgrid = new \SendGrid($_ENV['SENDGRID_API_KEY']);
        // try {
        //     $data = $sendgrid->send($email);
        //     $response['success'] = TRUE;
        //     // echo '<pre>';
        //     // print $response->statusCode() . "\n";
        //     // print_r($response->headers());
        //     // print $response->body() . "\n";
        // } catch (Exception $e) {
        //     $response['error'] = $e->getMessage();
        // }

		return $response;
	}
}