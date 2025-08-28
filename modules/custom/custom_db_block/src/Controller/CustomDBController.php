<?php

namespace Drupal\custom_db_block\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\custom_db_block\Service\CustomDBService;

class CustomDBController extends ControllerBase {

  protected $dbService;

  public function __construct(CustomDBService $dbService) {
    $this->dbService = $dbService;
  }

  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('custom_db_block.db_service')
    );
  }

  public function listData() {
    $data = $this->dbService->getData();

    return [
      '#theme' => 'node_field_data',
      '#data' => $data,
      '#cache' => ['max-age' => 0],
    ];
  }
}
