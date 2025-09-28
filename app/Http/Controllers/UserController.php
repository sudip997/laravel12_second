<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class UserController extends Controller
{
    //
	function users() {
		// $users = DB::table('users')->get();
		$users = DB::table('users')->where('password', 'rohit123')->get();
		return view('users', ['users' => $users]);
	}

	function insertUser() {
		$res = DB::table('users')->insert([
			'name' => 'Abhishek Sharma',
			'email' => 'abhishek321@yopmail.com',
			'password' => 'abhishek123'
		]);
		if($res) {
			return "User inserted";
		} else {
			return "Insertion failed";
		}
	}

	function updateUser() {
		$res = DB::table('users')->where('id', 3)->update([
			'name' => 'Axar Patel',
			'email' => 'axar321@yopmail.com',
			'password' => 'axar123'
		]);
		if($res) {
			return "User updated";
		} else {
			return "Update failed";
		}
	}

	function deleteUser() {
		$res = DB::table('users')->where('id', 2)->delete();
		if($res) {
			return "User deleted";
		} else {
			return "Deletion failed";
		}
	}

	function getUser() {
		$response = Http::get('https://jsonplaceholder.typicode.com/users/2');
		$res = $response->body();
		return view('user', ['data' => json_decode($res)]);
	}

	function queries() {
		echo "Queries";
	}

	function userLogin(Request $req) {
		echo "Request method is: ".$req->method()."<br><br>";
		echo "Path is: ".$req->path()."<br><br>";
		echo "Full URL is: ".$req->fullUrl()."<br><br>";

		if($req->isMethod('post')) {
			echo "Yes, the request method is post<br><br>";
		} else {
			echo "No, the request method is not post<br><br>";
		}

		if($req->is('user*')) {
			echo "Yes, the given pattern matches";
		} else {
			echo "No, the given pattern does not match";
		}

		echo "<br><br>";
		echo "IP Address is: ".$req->ip()."<br><br>";
		
	}
		
}
