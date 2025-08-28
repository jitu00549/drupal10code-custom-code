<?php

namespace Drupal\custom_form_module\Service;

use Drupal\Core\Messenger\MessengerInterface;

/**
 * Provides custom form service.
 */
class CustomFormService {

  /**
   * Messenger service.
   *
   * @var \Drupal\Core\Messenger\MessengerInterface
   */
  protected $messenger;

  /**
   * Constructor.
   */
  public function __construct(MessengerInterface $messenger) {
    $this->messenger = $messenger;
  }

  /**
   * Process form submission.
   */
  public function processForm($name) {
    $this->messenger->addStatus(t('Hello @name, form submitted successfully!', ['@name' => $name]));
  }

}
