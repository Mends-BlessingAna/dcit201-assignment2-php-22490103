# DCIT 201 Assignment 2 - PHP

## Student Information

- Full Name: Mends Blessing Ana
- Student ID: 22490103
- Course: DCIT 201 - Programming I
- University: University of Ghana
- Academic Year: 2026/2027

## Repository Link

https://github.com/Mends-BlessingAna/dcit201-assignment2-php-22490103

## Project Overview

This assignment demonstrates the four principles of object-oriented
programming in PHP: encapsulation, inheritance, polymorphism and
abstraction.

## Requirements

PHP 8.1 or later.

## How to Run

Run these commands from the main project directory.

### Question 1 - Encapsulation

```bash
php q1-encapsulation/index.php
```

### Question 2 - Inheritance

```bash
php q2-inheritance/index.php
```

### Question 3 - Polymorphism

```bash
php q3-polymorphism/index.php
```

### Question 4 - Abstraction

```bash
php q4-abstraction/index.php
```

## Question 1 - Encapsulation

### Difference Between Private and Readonly

A private property can only be accessed directly within the
class that declares it. A readonly property can be initialized
but cannot be modified after initialization.

The studentId property is public because other parts of the
program may need to read the student's ID. It is readonly
because the student's ID should not change after the record
has been created.

The scores property is private to prevent external code from
directly accessing or modifying the student's academic scores.
Scores must be added through the addScore() method, which
validates them before storing them.

### Program Output

```text
=== STUDENT ACADEMIC RECORD ===
Student ID: 22490103
Name: Nelly
Initial average: 0

Adding valid scores:
bool(true)
bool(true)
bool(true)

Testing invalid scores:
Score above 100: bool(false)
Duplicate course: bool(false)
Invalid course code: bool(false)
Negative score: bool(false)

Academic results:
Course count: 3
DCIT 201 score: 85
Average: 84.33
DCIT 201 grade: A
DCIT 203 grade: B+
MATH 223 grade: A
DCIT 211 grade: N/A

Testing encapsulation:
Updated name: Brooke Davis
Error: Name cannot be empty.
Error: Cannot access private property StudentRecord::$scores
Error: Cannot modify readonly property StudentRecord::$studentId
Error: Student ID must contain exactly 8 digits.
```

## Question 2 - Inheritance

### Protected and Private Properties

SmartPhone can access $this->name because the name property
is declared as protected in the Product class. Protected
properties can be accessed by their declaring class and
its subclasses.

SmartPhone cannot directly access $this->sku because sku
is declared as private in Product. However, SmartPhone can
access its value through the inherited public getSku() method.

### Final Method Experiment

When I attempted to override getSku() in the FoodItem class,
the following error occurred:

```text
Fatal error: Cannot override final method Product::getSku() in C:\Users\HP\Desktop\dcit201-assignment2-php-22490103\q2-inheritance\FoodItem.php on line 31
```

This error occurs because getSku() is declared as final
in the Product class. A final method can be inherited
but cannot be overridden by a subclass.

The temporary overriding method was removed after testing
to restore the working program.

### Program Output

```text
=== CAMPUS SHOP PRODUCTS ===
Royal Aroma Rice 5kg (FD-001) - GHS 150.00 | Expiry date: 2027-06-30
Blue Band Margarine (FD-002) - GHS 35.00 | Expiry date: 2026-12-20
Nasco Microwave (EL-001) - GHS 950.00 | Warranty: 24 months
iPhone 17 Pro Max (SP-001) - GHS 18500.00 | Warranty: 12 months | Storage: 256 GB

Checking food expiry dates:
Today's date: 2026-12-28
Rice expired: No
Margarine expired: Yes

Applying a 10% discount to the smartphone:
iPhone 17 Pro Max (SP-001) - GHS 16650.00 | Warranty: 12 months | Storage: 256 GB
Phone SKU: SP-001
Discounted price: GHS 16650

Testing inheritance:
SmartPhone is a Product: bool(true)
SmartPhone is an ElectronicItem: bool(true)
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

## Question 3 - Polymorphism

### How Checkout Handles Different Payment Methods

The checkout() function accepts any object that implements
the PaymentMethod interface.

Each payment class provides its own implementation of
getName() and getFee(). PHP executes the appropriate
implementation depending on the actual object passed
to the checkout() function.

Therefore, the same checkout() function produces different
results without checking the specific class of the object.

### Adding a New Payment Method

To support a gift voucher, a new GiftVoucher class would
be created that implements the PaymentMethod interface.

The new class would provide its own getName() and getFee()
methods. A GiftVoucher object could then be passed directly
to checkout().

The existing checkout() function and payment classes
would not need to be modified.

### Program Output

```text
=== CHECKOUT PAYMENT METHODS ===

Amount: GHS 200.00 | Method: Telecel Mobile Money (0200001234) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash Payment | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (Ecobank) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50

Testing invalid mobile money number:
Error: Phone number must contain 10 digits and start with 0.
```

## Question 4 - Abstraction

### Final and Abstract Methods

The export() method is declared as final because every
report must follow the same sequence of creating a header,
formatting the rows and generating a footer.

Declaring it final prevents subclasses from changing
this common export process.

The formatHeader() and formatRow() methods are abstract
because different report formats require different
implementations. Each concrete exporter must provide
its own implementation of these methods.

### Interface, Abstract Class and Trait

The Exportable interface defines the contract that every
report exporter must follow through the export() and
getFileExtension() methods.

The ReportExporter abstract class provides shared
properties, the common export process and the footer
implementation. It also defines abstract methods that
must be implemented by its concrete subclasses.

The Timestampable trait provides reusable timestamp
functionality through the stamp() method without
requiring another parent class.

### Generated Files

The program automatically creates an output folder
containing the following files:

- q4-abstraction/output/lab_scores.csv
- q4-abstraction/output/lab_scores.md

### Program Output

```text
=== LAB SCORE REPORT EXPORTERS ===

CSV Report:
Student ID,Name,Score
10000001,Brooke Davis,85
10000002,Jamie Scott,78
10000003,Haley James Scott,96
10000004,Nathan Scott,82
Records: 4
Generated on 2026-12-28

Markdown Report:
# DCIT 201 Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10000001 | Brooke Davis | 85 |
| 10000002 | Jamie Scott | 78 |
| 10000003 | Haley James Scott | 96 |
| 10000004 | Nathan Scott | 82 |

Records: 4
Generated on 2026-12-28

Saving reports:
CSV saved to: output/lab_scores.csv
Markdown saved to: output/lab_scores.md

Testing abstract class instantiation:
Error: Cannot instantiate abstract class ReportExporter
```

## AI Usage Declaration

I used ChatGPT as a learning and debugging assistant throughout this assignment. It helped me understand the requirements, PHP concepts, syntax and compiler errors through explanations and illustrative examples. It also helped me organize the README in order to improve the clarity of my own explanations.

I personalized the test data, executed the programs,
verified the outputs and performed the Git commits myself.
