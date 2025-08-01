<?php

/**
 * @file
 * Provides views data for the arabic_converter module.
 */

/**
 * Implements hook_views_data().
 */
function arabic_converter_views_data() {
  $data = [];

  // This is a virtual table, providing a base for our global field.
  $data['views']['table']['group'] = t('Global');
  $data['views']['table']['join'] = [
    // Exists for every view.
    '#global' => [],
  ];

  $data['views']['arabic_converter_field'] = [
    'title' => t('Arabic Converter'),
    'help' => t('A field that takes the output of another field and displays it as RTL text. Ideal for Arabic script.'),
    'field' => [
      'id' => 'arabic_converter_field',
    ],
  ];

  return $data;
}
