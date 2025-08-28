<?php

/**
 * @file
 * Install file to create database table.
 */

/**
 * Implements hook_schema().
 */
function my_crud_module_schema() {
  $schema['my_crud_table'] = [
    'description' => 'Table to store CRUD data.',
    'fields' => [
      'id' => [
        'description' => 'Primary Key',
        'type' => 'serial',
        'unsigned' => TRUE,
        'not null' => TRUE,
      ],
      'name' => [
        'description' => 'Name field',
        'type' => 'varchar',
        'length' => 255,
        'not null' => TRUE,
      ],
      'email' => [
        'description' => 'Email field',
        'type' => 'varchar',
        'length' => 255,
        'not null' => TRUE,
      ],
    ],
    'primary key' => ['id'],
  ];
  return $schema;
}
