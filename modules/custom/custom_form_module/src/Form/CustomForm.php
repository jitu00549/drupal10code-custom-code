<?php

namespace Drupal\custom_form_module\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\custom_form_module\Service\CustomFormService;

/**
 * Provides a simple custom form.
 */
class CustomForm extends FormBase {

  /**
   * Custom service.
   *
   * @var \Drupal\custom_form_module\Service\CustomFormService
   */
  protected $customService;

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('custom_form_module.custom_service')
    );
  }

  /**
   * Constructs the form object.
   */
  public function __construct(CustomFormService $customService) {
    $this->customService = $customService;
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'custom_form_module_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $form['name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Your Name'),
      '#required' => TRUE,
    ];

    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Submit'),
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $name = $form_state->getValue('name');
    $this->customService->processForm($name);
  }

}
