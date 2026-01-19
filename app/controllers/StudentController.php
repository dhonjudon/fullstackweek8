<?php

namespace Tusha\Wsp8\Controllers;

use Tusha\Wsp8\Models\Student;

class StudentController
{
	private $student;
	private $blade;

	public function __construct($pdo, $blade)
	{
		$this->student = new Student($pdo);
		$this->blade = $blade;
	}

	/**
	 * Display all students
	 */
	public function index()
	{
		try {
			$students = $this->student->all();
			return $this->blade->render('students.index', ['students' => $students]);
		} catch (\PDOException $e) {
			die("Couldn't fetch students! " . $e->getMessage());
		}
	}

	/**
	 * Show the form for adding a new student
	 */
	public function create()
	{
		return $this->blade->render('students.create');
	}

	/**
	 * Store a new student in the database
	 */
	public function store()
	{
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			header('Location: index.php?page=students');
			exit;
		}

		$name = $_POST['name'] ?? '';
		$email = $_POST['email'] ?? '';
		$course = $_POST['course'] ?? '';

		if (empty($name) || empty($email) || empty($course)) {
			$_SESSION['error'] = 'All fields are required!';
			header('Location: index.php?page=create');
			exit;
		}

		try {
			if ($this->student->create($name, $email, $course)) {
				$_SESSION['success'] = 'Student added successfully!';
				header('Location: index.php?page=students');
				exit;
			}
		} catch (\PDOException $e) {
			$_SESSION['error'] = 'Error adding student: ' . $e->getMessage();
			header('Location: index.php?page=create');
			exit;
		}
	}

	/**
	 * Show the form for editing a student
	 */
	public function edit($id)
	{
		try {
			$student = $this->student->find($id);
			if (!$student) {
				$_SESSION['error'] = 'Student not found!';
				header('Location: index.php?page=students');
				exit;
			}
			return $this->blade->render('students.edit', ['student' => $student]);
		} catch (\PDOException $e) {
			die("Error fetching student: " . $e->getMessage());
		}
	}

	/**
	 * Update a student record
	 */
	public function update($id)
	{
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			header('Location: index.php?page=students');
			exit;
		}

		$name = $_POST['name'] ?? '';
		$email = $_POST['email'] ?? '';
		$course = $_POST['course'] ?? '';

		if (empty($name) || empty($email) || empty($course)) {
			$_SESSION['error'] = 'All fields are required!';
			header("Location: index.php?page=edit&id=$id");
			exit;
		}

		try {
			if ($this->student->update($id, $name, $email, $course)) {
				$_SESSION['success'] = 'Student updated successfully!';
				header('Location: index.php?page=students');
				exit;
			}
		} catch (\PDOException $e) {
			$_SESSION['error'] = 'Error updating student: ' . $e->getMessage();
			header("Location: index.php?page=edit&id=$id");
			exit;
		}
	}

	/**
	 * Delete a student record
	 */
	public function delete($id)
	{
		try {
			if ($this->student->delete($id)) {
				$_SESSION['success'] = 'Student deleted successfully!';
			} else {
				$_SESSION['error'] = 'Failed to delete student!';
			}
		} catch (\PDOException $e) {
			$_SESSION['error'] = 'Error deleting student: ' . $e->getMessage();
		}

		header('Location: index.php?page=students');
		exit;
	}
}
?>