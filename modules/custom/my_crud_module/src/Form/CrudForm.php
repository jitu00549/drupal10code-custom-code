<?php

namespace Drupal\my_crud_module\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Database\Connection;
use Symfony\Component\DependencyInjection\ContainerInterface;

class CrudForm extends FormBase {

  protected $database;

  public function __construct(Connection $database) {
    $this->database = $database;
  }

  public static function create(ContainerInterface $container) {
    return new static($container->get('database'));
  }

  public function getFormId() {
    return 'my_crud_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state, $id = NULL) {
    $record = NULL;
    if ($id) {
      $record = $this->database->select('my_crud_table', 'm')
        ->fields('m')
        ->condition('id', $id)
        ->execute()
        ->fetchAssoc();
    }

    $form['name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Name'),
      '#default_value' => $record['name'] ?? '',
      '#required' => TRUE,
    ];

    $form['email'] = [
      '#type' => 'email',
      '#title' => $this->t('Email'),
      '#default_value' => $record['email'] ?? '',
      '#required' => TRUE,
    ];

    $form['id'] = [
      '#type' => 'hidden',
      '#value' => $id ?? '',
    ];

    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $id ? $this->t('Update') : $this->t('Add'),
    ];

    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {
    $values = $form_state->getValues();

    if (!empty($values['id'])) {
      // Update
      $this->database->update('my_crud_table')
        ->fields([
          'name' => $values['name'],
          'email' => $values['email'],
        ])
        ->condition('id', $values['id'])
        ->execute();
      $this->messenger()->addStatus($this->t('Record updated successfully.'));
    }
    else {
      // Insert
      $this->database->insert('my_crud_table')
        ->fields([
          'name' => $values['name'],
          'email' => $values['email'],
        ])
        ->execute();
      $this->messenger()->addStatus($this->t('Record added successfully.'));
    }

    $form_state->setRedirect('my_crud_module.list');
  }
}
