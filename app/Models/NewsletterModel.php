<?php namespace App\Models;

use CodeIgniter\Model;

class NewsletterModel extends Model
{
    protected $table = 'newsletter';
	protected $allowedFields = ['email'];
    protected $returnType     = 'array';
    // protected $protectFields = false; // to disable allowed fields

    protected $primaryKey = 'id';

    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules    = [
        'email'     => 'required|valid_email',
        // 'email'     => 'required|valid_email|is_unique[newsletter.email,id,{id}]',
        // 'cover_image'     => 'required',
        // 'slug'        => 'required|alpha_dash|is_unique[classes.slug,id,{id}]',
        // 'content'     => 'required',
    ];
    protected $validationMessages = [
        'email'     => [
            'required' => 'Your email address is required',
            // 'is_unique' => 'Email addres already in our database'
        ]
    ];
    protected $skipValidation     = false;

	protected $beforeInsert = ['prepare_data'];
	protected $beforeUpdate = ['prepare_data'];


	protected function prepare_data(array $data)
	{
		return $data;
	}

}