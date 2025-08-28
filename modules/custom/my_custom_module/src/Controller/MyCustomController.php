<?php

namespace Drupal\my_custom_module\Controller;

use Drupal\Core\Controller\ControllerBase;

class MyCustomController extends ControllerBase {

  public function hello() {
    $build = [
        '#title' => 'hello world custom modules',
        '#markup' => '<h1>Hello World Page opened in new tab!</h1>',
        '#attached' => [
        'library' => [
          'my_custom_module/hello_alert',
        ],
      ],
    ];

    return $build;
  }

}
