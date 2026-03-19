<?php namespace App\Models;

use CodeIgniter\Model;

class SettingsModel extends Model
{
    protected $table = 'settings';
	protected $allowedFields = ['header_js', 
                                'footer_js', 
                                'facebook', 
                                'instagram', 
                                'linkedin', 
                                'twitter', 
                                'youtube', 
                                'google_analytics', 
                                'logo', 
                                'main_name', 
                                'main_email', 
                                'main_phone', 
                                'main_address', 
                                'footer_text', 
                                'cookie_name', 
                                'cover_image', 
                                'popup_image', 
                                'popup_title', 
                                'popup_description', 
                                'popup_button_label', 
                                'popup_link', 
                                'popup_button_label_logged', 
                                'popup_link_logged', 
                                'show_popup', 
                                'newDateOfModification', 
                                'aircraftLightPrice', 
                                'fromDateValue', 
                                'toDateValue', 
                                'postedFuelPriceValue', 
                                'lightValue', 
                                'midValue', 
                                'superMidValue', 
                                'heavyValue', 
                                'revenueChartData', 
                                'revenueChartCategories', 
                                'site_name',
                                'announcement_bar', 
                                'announcement_url', 
                                'announcement_bar_en', 
                                'announcement_url_en', 
                                'announcement_show', 
                                'announcement_cookie'
                              ];
    protected $returnType     = 'array';
    // protected $protectFields = false; // to disable allowed fields

    protected $primaryKey = 'id';

    protected $useSoftDeletes = true;
    protected $useTimestamps = true;

    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules    = [
        'id'             => 'max_length[19]|is_natural',
        'main_name'      => 'required|min_length[2]',
        'main_email'     => 'required|valid_email',
        'main_phone'     => 'required|min_length[2]'
        // 'slug'        => 'required|alpha_dash|is_unique[classes.slug,id,{id}]',
        // 'content'     => 'required',
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

	protected $beforeInsert = ['prepare_data'];
	protected $beforeUpdate = ['prepare_data'];

	// public function add_gallery($page_id = 0, $gallery = array())
	// {
	// 	$response['success'] = FALSE;
	// 	$db      = \Config\Database::connect();
	// 	$builder = $db->table('classes_galleries');
	// 	$builder->delete(['page_id' => $page_id]);
	// 	if (count($gallery) > 0)
	// 	{
	// 		$builder->insertBatch($gallery);
	// 	}

	// 	/*
	// 	if (count($users) == 1)
	// 	{
	// 		$response['user_id'] = $users[0]['id'];
	// 		$response['success'] = TRUE;
	// 	}
	// 	else
	// 	{
	// 		$response['error'] = 'Bad username or password.';
	// 	}*/
	// 	return $response;
	// }

	protected function prepare_data(array $data)
	{
		return $data;
	}

}