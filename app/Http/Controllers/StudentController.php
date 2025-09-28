<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    //
	public function getStudents() {
		// $students = Student::all();
		$students = Student::get();	// same as all()
		// $students = Student::where('batch', '2019')->get();
		return view('students', ['students' => $students]);
	}

	public function insertStudent() {
		$res = Student::insert([
			'name' => 'John Doe',
			'email' => 'john321@yopmail.com',
			'batch' => '2020'
		]);
		if($res) {
			return "Student inserted";
		} else {
			return "Insertion failed";
		}
	}

	function updateStudent() {
		$res = Student::where('id', 3)->update([
			'email' => 'alia@gmail.com',
			'batch' => '2021'
		]);
		if($res) {
			return "Student updated";
		} else {
			return "Update failed";
		}
	}

	function deleteStudent() {
		$res = Student::where('id', 2)->delete();
		if($res) {
			return "Student deleted";
		} else {
			return "Deletion failed";
		}
	}

	public function addStudent(Request $request) {
		// return $request->input();
		$student = new Student;
		$student->name = $request->input('name');
		$student->email = $request->input('email');
		$student->batch = $request->input('batch');
		$res = $student->save();
		if($res) {
			return back()->with('success', 'Student added successfully!');
		} else {
			return back()->with('fail', 'Something went wrong, failed to add student.');
		}
	}

	function updateStud(Request $request) {
		$student = Student::find(4);
		$student->name = $request->input('name');
		$student->email = $request->input('email');
		$student->batch = $request->input('batch');
		$res = $student->save();
		if($res) {
			return back()->with('success', 'Student updated successfully!');
		} else {
			return back()->with('fail', 'Something went wrong, failed to update student.');
		}
	}

	function deleteStud(Request $request) {
		$student = Student::find(5);
		$res = $student->delete();
		if($res) {
			return back()->with('success', 'Student deleted successfully!');
		} else {
			return back()->with('fail', 'Something went wrong, failed to delete student.');
		}
	}

	function any(Request $request) {
		return "Any method is allowed";
	}
}
