# Question 1: Encapsulation – Student Academic Record

## Introduction

This program demonstrates encapsulation in PHP using a StudentRecord class. It stores student information and course scores securely.

## Difference Between Private and Readonly

**Private:**
Private is an access modifier that prevents a property from being accessed directly outside its class. It protects data from unauthorized access.

**Readonly:**
Readonly means a property can only be assigned once. After its initial assignment, its value cannot be changed.

## Why Student ID is Public and Readonly

The student ID is public so that other parts of the program can read it directly. It is readonly because a student's ID should not change after the record has been created.

## Why Scores is Private

The scores property is private to protect students' academic results. Scores can only be added through the addScore() method, which validates the course code, score range and duplicate courses.

## Methods Used

1. setName() – Sets and validates the student's name.
2. getName() – Returns the student's name.
3. addScore() – Adds a valid course score.
4. getScore() – Returns a course score.
5. getCourseCount() – Returns the number of courses.
6. getAverage() – Calculates the average score.
7. getGrade() – Returns the grade for a course.

## Conclusion

The program demonstrates encapsulation by protecting sensitive student information, validating data and controlling access to class properties.