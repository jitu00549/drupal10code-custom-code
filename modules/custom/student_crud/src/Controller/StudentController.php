<?php

namespace Drupal\student_crud\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\student_crud\Service\StudentService;
use Drupal\Core\Link;
use Drupal\Core\Url;

class StudentController extends ControllerBase {

  protected $studentService;

  public function __construct(StudentService $studentService) {
    $this->studentService = $studentService;
  }

  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('student_crud.student_service')
    );
  }

  public function list() {
    $students = $this->studentService->getStudents();

    $rows = [];
    foreach ($students as $student) {
      $rows[] = [
        $student->id,
        $student->name,
        $student->email,
      ];
    }

    $header = ['ID', 'Name', 'Email'];

    $build['add_link'] = [
      '#markup' => Link::fromTextAndUrl('Add Student', Url::fromRoute('student_crud.student_add'))->toString(),
    ];

    $build['table'] = [
      '#type' => 'table',
      '#header' => $header,
      '#rows' => $rows,
      '#empty' => 'No students found.',
    ];

    return $build;
  }
}
