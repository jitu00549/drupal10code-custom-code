<?php

namespace Drupal\custom_user_registration\Service;

use Drupal\Core\Mail\MailManagerInterface;
use Drupal\Core\Messenger\MessengerInterface;
use Drupal\user\Entity\User;
use Drupal\Core\StringTranslation\StringTranslationTrait;

/**
 * Handles custom user registration logic.
 */
class UserRegistrationService {
  use StringTranslationTrait;

  protected $mailManager;
  protected $messenger;

  public function __construct(MailManagerInterface $mailManager, MessengerInterface $messenger) {
    $this->mailManager = $mailManager;
    $this->messenger = $messenger;
  }

  /**
   * Register user.
   */
  public function registerUser(array $form, array &$form_state) {
    $user = User::create([
      'name' => $form_state['values']['name'],
      'mail' => $form_state['values']['mail'],
      'pass' => $form_state['values']['pass'],
      'status' => 1,
    ]);
    $user->save();

    // Send welcome email
    $params['subject'] = $this->t('Welcome to our site!');
    $params['message'] = $this->t('Hi @name, thanks for registering.', ['@name' => $user->getAccountName()]);
    $this->mailManager->mail('custom_user_registration', 'welcome_mail', $user->getEmail(), $user->getPreferredLangcode(), $params);

    $this->messenger->addStatus($this->t('Registration successful. Welcome, @name!', ['@name' => $user->getAccountName()]));
  }
}
