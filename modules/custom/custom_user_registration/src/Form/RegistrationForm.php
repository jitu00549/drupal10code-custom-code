<?php

namespace Drupal\custom_user_registration\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\custom_user_registration\Service\UserRegistrationService;

/**
 * Provides a custom user registration form.
 */
class RegistrationForm extends FormBase {

  /**
   * The user registration service.
   *
   * @var \Drupal\custom_user_registration\Service\UserRegistrationService
   */
  protected UserRegistrationService $registrationService;

  /**
   * Constructs a new RegistrationForm object.
   */
  public function __construct(UserRegistrationService $registrationService) {
    $this->registrationService = $registrationService;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get('custom_user_registration.registration_service'),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'custom_user_registration_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Username'),
      '#required' => TRUE,
    ];

    $form['mail'] = [
      '#type' => 'email',
      '#title' => $this->t('Email'),
      '#required' => TRUE,
    ];

    $form['pass'] = [
      '#type' => 'password_confirm',
      '#size' => 25,
      '#required' => TRUE,
    ];

    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Register'),
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state): void {
    if (strlen($form_state->getValue('name')) < 3) {
      $form_state->setErrorByName('name', $this->t('Username must be at least 3 characters long.'));
    }
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $username = $form_state->getValue('name');
    $email = $form_state->getValue('mail');
    $password = $form_state->getValue('pass')['pass1'];

    $result = $this->registrationService->registerUser($username, $email, $password);

    if ($result) {
      $this->messenger()->addMessage($this->t('User %name registered successfully!', ['%name' => $username]));
    }
    else {
      $this->messenger()->addError($this->t('Registration failed. Please try again.'));
    }
  }

}
