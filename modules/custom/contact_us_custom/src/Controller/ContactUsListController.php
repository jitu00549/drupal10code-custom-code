<?php

namespace Drupal\contact_us_custom\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Database\Database;

class ContactUsListController extends ControllerBase {

  public function list() {
    $header = ['ID', 'Name', 'Email', 'Phone', 'Subject', 'Message', 'Submitted'];
    $rows = [];

    $results = Database::getConnection()->select('contact_us_custom', 'c')
      ->fields('c')
      ->execute()
      ->fetchAll();

    foreach ($results as $row) {
      $rows[] = [
        $row->id,
        $row->name,
        $row->email,
        $row->phone,
        $row->subject,
        $row->message,
        date('Y-m-d H:i', $row->created),
      ];
    }

    return [
      '#type' => 'table',
      '#header' => $header,
      '#rows' => $rows,
      '#empty' => $this->t('No submissions yet.'),
    ];
  }
}
