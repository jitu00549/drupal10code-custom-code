<?php

namespace Drupal\student_crud\Service;

use Drupal\Core\Database\Connection;

class StudentService {

  protected $database;

  public function __construct(Connection $database) {
    $this->database = $database;
  }

  public function getStudents() {
    return $this->database->select('students', 's')
      ->fields('s', ['id', 'name', 'email'])
      ->execute()
      ->fetchAll();
  }

  public function addStudent($name, $email) {
    return $this->database->insert('students')
      ->fields([
        'name' => $name,
        'email' => $email,
      ])
      ->execute();
  }
}
