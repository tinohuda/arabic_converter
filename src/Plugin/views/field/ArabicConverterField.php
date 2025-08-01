<?php

namespace Drupal\arabic_converter\Plugin\views\field;

use Drupal\Core\Form\FormStateInterface;
use Drupal\views\Plugin\views\field\FieldPluginBase;
use Drupal\views\ResultRow;
use Drupal\views\Plugin\views\display\DisplayPluginBase;
use Drupal\views\ViewExecutable;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\arabic_converter\ArabicConverter;

/**
 * A handler to provide a field that transliterates Latin text to Arabic script.
 *
 * @ingroup views_field_handlers
 *
 * @ViewsField("arabic_converter_field")
 */
class ArabicConverterField extends FieldPluginBase {

  /**
   * The Arabic converter service.
   *
   * @var \Drupal\arabic_converter\ArabicConverter
   */
  protected $arabicConverter;

  /**
   * The original field handler.
   *
   * @var \Drupal\views\Plugin\views\field\FieldPluginBase|null
   */
  protected $sourceFieldHandler;

  /**
   * Constructs an ArabicConverterField object.
   *
   * @param array $configuration
   *   A configuration array containing information about the plugin instance.
   * @param string $plugin_id
   *   The plugin_id for the plugin instance.
   * @param mixed $plugin_definition
   *   The plugin implementation definition.
   * @param \Drupal\arabic_converter\ArabicConverter $arabic_converter
   *   The Arabic converter service.
   */
  public function __construct(array $configuration, $plugin_id, $plugin_definition, ArabicConverter $arabic_converter) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->arabicConverter = $arabic_converter;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('arabic_converter.converter')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function init(ViewExecutable $view, DisplayPluginBase $display, array &$options = NULL) {
    parent::init($view, $display, $options);
    if (!empty($this->options['source_field'])) {
      $this->sourceFieldHandler = $this->displayHandler->getHandler('field', $this->options['source_field']);
    }
  }

  /**
   * {@inheritdoc}
   */
  protected function defineOptions() {
    $options = parent::defineOptions();
    $options['source_field'] = ['default' => ''];
    return $options;
  }

  /**
   * {@inheritdoc}
   */
  public function buildOptionsForm(&$form, FormStateInterface $form_state) {
    parent::buildOptionsForm($form, $form_state);
    $options = [];
    $all_fields = $this->view->getDisplay()->getOption('fields');
    foreach ($all_fields as $field_id => $field_info) {
      if ($field_id === $this->options['id']) {
        break;
      }
      $handler = $this->displayHandler->getHandler('field', $field_id);
      $options[$field_id] = $handler->adminLabel() . ' (' . $field_id . ')';
    }
    if (empty($options)) {
      $form['source_field']['#markup'] = '<div class="messages messages--warning">' . $this->t('You must add another field to the view before this one to act as a source.') . '</div>';
    }
    else {
      $form['source_field'] = [
        '#type' => 'select',
        '#title' => $this->t('Source Field'),
        '#description' => $this->t('Select the field to transliterate into Arabic script.'),
        '#options' => $options,
        '#default_value' => $this->options['source_field'],
        '#required' => TRUE,
      ];
    }
  }

  /**
   * {@inheritdoc}
   */
  public function query() {
    // Ensure the source field is part of the query.
    if ($this->sourceFieldHandler) {
      $this->sourceFieldHandler->ensureMyTable();
    }
  }

  /**
   * {@inheritdoc}
   */
  public function render(ResultRow $values) {
    if (empty($this->sourceFieldHandler)) {
      return [];
    }

    // The robust approach: Get the raw value directly from the entity.
    $entity = $this->sourceFieldHandler->getEntity($values);
    if (!$entity) {
      return [];
    }

    $field_name = $this->sourceFieldHandler->field;
    if (!$entity->hasField($field_name)) {
      return [];
    }

    // Get the first item from the field.
    $field_item = $entity->get($field_name)->first();
    if (empty($field_item)) {
      return [];
    }

    // Get the raw string value from the 'value' property.
    $raw_value = $field_item->get('value')->getValue();

    if (is_string($raw_value) && !empty($raw_value)) {
      // Call the Arabic converter service.
      $arabic_text = $this->arabicConverter->transliterate($raw_value);

      // Use an inline template for safe, cacheable rendering.
      return [
        '#type' => 'inline_template',
        '#template' => '<div dir="rtl" class="arabic-text">{{ arabic_content }}</div>',
        '#context' => [
          'arabic_content' => $arabic_text,
        ],
      ];
    }

    return [];
  }

}