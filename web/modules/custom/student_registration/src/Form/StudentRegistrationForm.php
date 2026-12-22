<?php
namespace Drupal\student_registration\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\node\Entity\Node;

class StudentRegistrationForm extends FormBase {

  public function getFormId() {
    return 'student_registration_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state) {

    $form['student_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Student Name'),
      '#required' => TRUE,
    ];

    $form['email'] = [
      '#type' => 'email',
      '#title' => $this->t('Student Email'),
      '#required' => TRUE,
    ];

    $form['age'] = [
      '#type' => 'number',
      '#title' => $this->t('Student Age'),
      '#required' => TRUE,
      '#min' => 1,
      '#max' => 100,
    ];

    $form['course'] = [
      '#type' => 'select',
      '#title' => $this->t('Select Course'),
      '#options' => [
        'php' => $this->t('PHP'),
        'drupal' => $this->t('Drupal'),
        'uiux' => $this->t('UI/UX Design'),
      ],
      '#required' => TRUE,
      '#empty_option' => $this->t('- Select Course -'),
    ];
    $form['student_class'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Student Class'),
      '#required' => TRUE,
    ];

    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Save Student'),
    ];

    return $form;
  }

  public function validateForm(array &$form, FormStateInterface $form_state) {
    // Custom validation will be added in our next lesson.
      // Get student name.
    $name = $form_state->getValue('student_name');

    // Validate student name.
    if (strlen(trim($name)) < 3) {
        $form_state->setErrorByName(
            'student_name',
             $this->t('Student name must contain at least 3 characters.')
        );
     }

     // Get student email.
    $email = $form_state->getValue('email');

    // Validate email.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $form_state->setErrorByName(
        'email',
        $this->t('Please enter a valid email address.')
    );
    }
    // Get student age.
    $age = $form_state->getValue('age');

    // Validate student age.
    if ($age < 5 || $age > 18) {
    $form_state->setErrorByName(
        'age',
        $this->t('Student age must be between 5 and 18 years.')
    );
    }
    // Get selected course.
    $course = $form_state->getValue('course');

    // Validate course selection.
    if (empty($course)) {
    $form_state->setErrorByName(
        'course',
        $this->t('Please select a course.')
    );
    }
    $class = $form_state->getValue('student_class');

    if (empty(trim($class))) {
      $form_state->setErrorByName(
        'student_class',
        $this->t('Please enter the student class.')
      );
    }
  }
  
public function submitForm(array &$form, FormStateInterface $form_state) {

  // Get submitted form values.
  $name = $form_state->getValue('student_name');
  $email = $form_state->getValue('email');
  $age = $form_state->getValue('age');
  $class = $form_state->getValue('student_class');
  $course = $form_state->getValue('course');

  // Convert course machine value to display label.
  $course_options = [
    'php' => 'PHP',
    'drupal' => 'Drupal',
    'uiux' => 'UI/UX Design',
  ];

  $course_label = $course_options[$course];

  // Create a new Student node.
  $student = Node::create([
    'type' => 'student',
    'title' => $name,
    'field_student_email' => $email,
    'field_student_age' => $age,
    'field_class' => $class,
    'field_course' => $course_label,
    'status' => 1,
  ]);

  // Save student permanently.
  $student->save();

  // Display success message.
  $this->messenger()->addStatus(
    $this->t('Student @name registered successfully!', [
      '@name' => $name,
    ])
  );

}

}
