<?php

namespace Drupal\custom_db_block\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\custom_db_block\Service\CustomDBService;

/**
 * Provides a 'Custom DB Block' block.
 *
 * @Block(
 *   id = "custom_db_block",
 *   admin_label = @Translation("Custom DB Block")
 * )
 */
class CustomDBBlock extends BlockBase implements ContainerFactoryPluginInterface {

  protected $dbService;

  public function __construct(array $configuration, $plugin_id, $plugin_definition, CustomDBService $dbService) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->dbService = $dbService;
  }

  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('custom_db_block.db_service')
    );
  }

  public function build() {
    $data = $this->dbService->getData();

    $header = [
      $this->t('NID'),
      $this->t('Title'),
    ];

    $rows = [];
    foreach ($data as $row) {
      $rows[] = [
        $row->nid,
        $row->title,
      ];
    }

    return [
      '#type' => 'table',
      '#header' => $header,
      '#rows' => $rows,
      '#empty' => $this->t('No data available'),
      '#cache' => ['max-age' => 0],
    ];
  }

}
