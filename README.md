# Student Academic Record System

## Description

The Student Academic Record System is a PHP
program that stores student information and
course scores.

It uses encapsulation to protect student data
and validates scores before adding them.

## Features

1. Stores student ID and student name.
2. Validates student IDs to ensure they contain
   exactly 8 digits.
3. Stores course scores in a private array.
4. Prevents duplicate course entries.
5. Rejects invalid course codes.
6. Rejects scores outside the range of 0 to 100.
7. Calculates the average score.
8. Determines grades using a match expression.
9. Protects student information through
   encapsulation.

## Difference Between Private and Readonly

Private and readonly are different property
modifiers in PHP.

### Private

A private property can only be accessed
directly inside the class where it is declared.

It protects data from direct external access.

### Readonly

A readonly property can be initialized only once.

After initialization, its value cannot be
reassigned.

It allows data to be read from outside when
declared public readonly.

## Why StudentId Is Public Readonly

The studentId property is public so that other
parts of the program can read the student's ID.

It is readonly because the ID must not change
after the student record has been created.

This protects the identity of the student.

## Why Scores Is Private

The scores property is private because course
scores must not be accessed or modified directly
from outside the class.

Scores can only be added through addScore(),
which validates the course code, score range
and duplicate entries.

This ensures that the academic records remain
protected and valid.

## Methods Used

- setName(): Validates and updates the name.
- getName(): Returns the student name.
- addScore(): Validates and adds course scores.
- getScore(): Returns a course score.
- getCourseCount(): Returns the number of courses.
- getAverage(): Calculates the average score.
- getGrade(): Determines the grade for a course.

## Running the Program

Run the following command:

php index.php

## Conclusion

The system demonstrates encapsulation in PHP
by protecting student data, validating inputs
and controlling how course scores are stored
and retrieved.

# dcit201-assignment2-php--22492360-
