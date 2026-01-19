<?php

namespace Tusha\Wsp8\Models;

class Student
{
	private \PDO $pdo;

	public function __construct(\PDO $pdo)
	{
		$this->pdo = $pdo;
	}

	/**
	 * Retrieve all students
	 */
	public function all()
	{
		$sql = "SELECT * FROM students";
		$stmt = $this->pdo->query($sql);
		$students = $stmt->fetchAll(\PDO::FETCH_ASSOC);
		return $students;
	}

	/**
	 * Find a student by ID
	 */
	public function find(int $id)
	{
		$sql = "SELECT * FROM students WHERE id = :id";
		$stmt = $this->pdo->prepare($sql);
		$stmt->bindParam(':id', $id, \PDO::PARAM_INT);
		$stmt->execute();
		$student = $stmt->fetch(\PDO::FETCH_ASSOC);
		return $student;
	}

	/**
	 * Create a new student
	 */
	public function create(string $name, string $email, string $course)
	{
		$sql = "INSERT INTO students (name, email, course) VALUES (:name, :email, :course)";
		$stmt = $this->pdo->prepare($sql);
		$stmt->bindParam(':name', $name);
		$stmt->bindParam(':email', $email);
		$stmt->bindParam(':course', $course);
		return $stmt->execute();
	}

	/**
	 * Update an existing student
	 */
	public function update(int $id, string $name, string $email, string $course)
	{
		$sql = "UPDATE students SET name = :name, email = :email, course = :course WHERE id = :id";
		$stmt = $this->pdo->prepare($sql);
		$stmt->bindParam(':id', $id, \PDO::PARAM_INT);
		$stmt->bindParam(':name', $name);
		$stmt->bindParam(':email', $email);
		$stmt->bindParam(':course', $course);
		return $stmt->execute();
	}

	/**
	 * Delete a student
	 */
	public function delete(int $id)
	{
		$sql = "DELETE FROM students WHERE id = :id";
		$stmt = $this->pdo->prepare($sql);
		$stmt->bindParam(':id', $id, \PDO::PARAM_INT);
		return $stmt->execute();
	}
}
?>