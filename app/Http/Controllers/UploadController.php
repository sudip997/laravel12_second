<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UploadController extends Controller
{
    function upload(Request $req) 
	{
		$path = $req->file('file')->store('images', 'public');
		$filenameArray = explode('/', $path);
		$filename = $filenameArray[count($filenameArray) - 1];
		return view('upload', ['filename' => $filename]);
	}
}
