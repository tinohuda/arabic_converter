<?php

namespace Drupal\arabic_converter\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Provides a settings form for the Arabic Converter module.
 */
class ArabicConverterSettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return [
      'arabic_converter.settings',
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'arabic_converter_settings_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $form['description'] = [
      '#markup' => $this->t('This module provides functionality to convert Latin text to Arabic script.'),
    ];

    // You can add configuration options here in the future.
    // For example:
    /*
    $config = $this->config('arabic_converter.settings');
    $form['arabic_converter_example_setting'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Enable example setting'),
      '#default_value' => $config->get('example_setting'),
    ];
    */

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    parent::submitForm($form, $form_state);

    // Save configuration here if you add any settings.
    /*
    $this->config('arabic_converter.settings')
      ->set('example_setting', $form_state->getValue('arabic_converter_example_setting'))
      ->save();
    */
  }

}
