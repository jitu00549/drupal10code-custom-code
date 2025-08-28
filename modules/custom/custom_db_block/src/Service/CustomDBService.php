<?php

namespace Drupal\custom_db_block\Service;

use Drupal\Core\Database\Connection;

class CustomDBService {

  protected $database;

  public function __construct(Connection $database) {
    $this->database = $database;
  }

  public function getData() {
    // Example: Fetch last 5 nodes of type "article"
    $query = $this->database->select('node_field_data', 'n')
      ->fields('n', ['nid', 'title'])
      ->condition('n.type', 'news')
      ->orderBy('n.created', 'DESC')
      ->range(0, 50)
      ->execute();

    return $query->fetchAll();
  }

}
