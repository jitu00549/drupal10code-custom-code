<?php

namespace Drupal\student_crud\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\student_crud\Service\StudentService;

class StudentAddForm extends FormBase {

  protected $studentService;

  public function __construct(StudentService $studentService) {
    $this->studentService = $studentService;
  }

  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('student_crud.student_service')
    );
  }

  public function getFormId() {
    return 'student_add_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state) {
    $form['name'] = [
      '#type' => 'textfield',
      '#title' => 'Name',
      '#required' => TRUE,
    ];

    $form['email'] = [
      '#type' => 'email',
      '#title' => 'Email',
      '#required' => TRUE,
    ];

    $form['submit'] = [
      '#type' => 'submit',
      '#value' => 'Save',
    ];

    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {
    $this->studentService->addStudent(
      $form_state->getValue('name'),
      $form_state->getValue('email')
    );

    $this->messenger()->addMessage('Student added successfully.');
    $form_state->setRedirect('student_crud.student_list');
  }
}
