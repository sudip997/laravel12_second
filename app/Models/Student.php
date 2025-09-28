<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    //
	public $timestamps = false;	// to disable created_at and updated_at
	
	protected $fillable = [
		'name',
		'email',
		'batch'
	];
}
