# DCIT 201 Assignment 2: Object-Oriented Programming Principles in PHP

- **Name:** Belinda Avorgbedor
- **Student ID:** 22464745
- **Repository:** https://github.com/belindadev/dcit201-assignment2-php-22464745

## How to Run Each Question

- **Question 1:** `cd q1-encapsulation && php index.php`
- **Question 2:** `cd q2-inheritance && php index.php`
- **Question 3:** `cd q3-polymorphism && php index.php`
- **Question 4:** `cd q4-abstraction && php index.php`

## Program Output

### Question 1: Encapsulation






### Question 2: Inheritance
`SmartPhone` can access `$this->name` because `$name` is declared `protected` in `Product`, which makes it visible to `Product` and all subclasses that inherit from it (`ElectronicItem` and `SmartPhone`). It cannot access `$this->sku` directly because `$sku` is `private` to `Product`, so subclasses must read it through the `getSku()` method.

