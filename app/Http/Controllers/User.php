<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class User extends Controller
{
    function login()
	{
		return view('login');
	}

	function loginUser(Request $req)
	{
		$req->session()->put('user', $req->username);
		$req->session()->put('allData', $req->input());
		return redirect('profile');
	}

	function logout()
	{
		session()->pull('user');
		return redirect('profile');
		// return redirect('login');
	}

	function addUser(Request $req)
	{
		// $allData = $req->input();
		$req->session()->flash('message', 'user added successfully');
		return redirect('add-user');
	}
}
