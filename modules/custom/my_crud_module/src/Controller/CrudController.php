<?php

namespace Drupal\my_crud_module\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Database\Connection;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Link;
use Drupal\Core\Url;
use Drupal\Core\Pager\PagerManagerInterface;
use Drupal\Core\Pager\PagerParametersInterface;

/**
 * Controller for CRUD module.
 */
class CrudController extends ControllerBase {

  protected $database;

  public function __construct(Connection $database) {
    $this->database = $database;
  }

  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('database')
    );
  }

  /**
   * List page with pagination
   */
  public function list() {

    $header = [
      'id' => $this->t('ID'),
      'name' => $this->t('Name'),
      'email' => $this->t('Email'),
      'operations' => $this->t('Operations'),
    ];

    // Number of records per page
    $limit = 100;

    // Get current page from query string
    $current_page = \Drupal::request()->query->get('page') ?? 0;

    // Query with pager
    $query = $this->database->select('my_crud_table', 'm')
      ->fields('m')
      ->range($current_page * $limit, $limit);

    $results = $query->execute()->fetchAll();

    // Total count for pager
    $total = $this->database->select('my_crud_table', 'm')
      ->countQuery()
      ->execute()
      ->fetchField();

    $rows = [];
    foreach ($results as $row) {
      $edit_url = Url::fromRoute('my_crud_module.edit', ['id' => $row->id]);
      $delete_url = Url::fromRoute('my_crud_module.delete', ['id' => $row->id]);

      $rows[] = [
        'id' => $row->id,
        'name' => $row->name,
        'email' => $row->email,
        'operations' => Link::fromTextAndUrl('Edit', $edit_url)->toString() . ' | ' .
                        Link::fromTextAndUrl('Delete', $delete_url)->toString(),
      ];
    }

      // Add button URL
    $add_url = Url::fromRoute('my_crud_module.add');
    $add_link = Link::fromTextAndUrl($this->t('Add New Record'), $add_url)->toString();

    // Render array
    $build = [];

    // Add button at top
    $build['add_button'] = [
        '#markup' => '<p>' . $add_link . '</p>',
    ];

    // Table
    $build['table'] = [
        '#type' => 'table',
        '#header' => $header,
        '#rows' => $rows,
        '#empty' => $this->t('No records found.'),
    ];

    // Pager
    $build['pager'] = [
        '#type' => 'pager',
        '#element' => 0,
    ];

    return $build;
}

  /**
   * Delete record
   */
 public function delete($id) {
    if (!$this->currentUser()->hasPermission('access crud page')) {
        throw new AccessDeniedHttpException();
    }

    $this->database->delete('my_crud_table')
        ->condition('id', $id)
        ->execute();

    $this->messenger()->addStatus($this->t('Record deleted successfully.'));
    return $this->redirect('my_crud_module.list');
}

}
