<?php

namespace Drupal\student_registration\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\node\Entity\Node;

class StudentListController extends ControllerBase {

  public function studentList() {

    // Load all published Student nodes.
    $students = Node::loadMultiple(
      \Drupal::entityQuery('node')
        ->condition('type', 'student')
        ->condition('status', 1)
        ->accessCheck(TRUE)
        ->execute()
    );

    // Prepare student details.
// Prepare student details.
$rows = [];

foreach ($students as $student) {

  $rows[] = [
    $student->getTitle(),
    $student->get('field_student_email')->value,
    $student->get('field_student_age')->value,
    $student->get('field_class')->value,
    $student->get('field_course')->value,
    [
      'data' => [
        '#type' => 'link',
        '#title' => 'View Profile',
        '#url' => $student->toUrl(),
      ],
    ],
    [
  'data' => [
    '#type' => 'link',
    '#title' => 'Edit',
    '#url' => $student->toUrl('edit-form'),
  ],
],
    [
  'data' => [
    '#type' => 'link',
    '#title' => 'Delete',
    '#url' => $student->toUrl('delete-form'),
  ],
],
  ];

}

    // Display student details in a table.
    return [
      '#type' => 'table',
      '#header' => [
  'Student Name',
  'Email',
  'Age',
  'Class',
  'Course',
  'Action',
  'Edit',
  'Delete',
      ],
      '#rows' => $rows,
      '#empty' => 'No students registered yet.',
      '#cache' => [
        'max-age' => 0,
      ],
    ];

  }

}