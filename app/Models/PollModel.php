<?php namespace App\Models;

use CodeIgniter\Model;

class PollModel extends Model
{
    protected $table = 'poll';
	protected $allowedFields = ['email', 'poll_id', 'question1', 'question2', 'question3', 'question4', 'question5', 'question6', 'question7', 'question8'];
    protected $returnType     = 'array';
    // protected $protectFields = false; // to disable allowed fields

    protected $primaryKey = 'id';

    protected $useSoftDeletes = true;
    protected $useTimestamps = true;

    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules    = [
        'email'        => 'required|valid_email|is_unique[poll.email,id,{id}]',
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

	protected $beforeInsert = ['prepare_data'];
	//protected $beforeUpdate = ['prepare_data'];

	protected function prepare_data(array $data)
	{
		return $data;
	}

}