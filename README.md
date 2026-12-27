# DCIT 201 Assignment 2: OOP in PHP

**Name:** Brafi Banabas
**Student ID:** 22453123
**Repository:** https://github.com/Brafi21/dcit201-assignment2-php-22453123

## Question 1: Encapsulation

A student academic record system that protects student information and validates course scores.

**Run:**
```bash
php q1-encapsulation/index.php
```

### Output

```text
Student: Brafi Banabas (22453123)
Empty average: 0

DCIT 201 added: true
MATH 121 added: true
STAT 111 added: true
Score above 100: false
Duplicate course: false
Bad course code: false
Negative score: false
Courses: 3
Average: 73.67
DCIT 201 grade: A
MATH 121 grade: B
STAT 111 grade: C+
DCIT 999 grade: N/A
Empty name rejected: Name cannot be empty.
Private scores inaccessible: Cannot access private property StudentRecord::$scores
Readonly ID unchanged: Cannot modify readonly property StudentRecord::$studentId
Invalid ID rejected: Student ID must be exactly 8 digits.
```

### Private vs Readonly

Private prevents a property from being accessed directly outside its class. Readonly allows a property to be assigned once and prevents it from being changed afterward.

The student ID is public readonly because it should be accessible but must not change after the student record is created. The scores property is private because it must be protected from direct modification. Scores can only be added through the addScore() method, which validates the information.

---

## Question 2: Inheritance

A campus shop product management system that uses inheritance to share properties and methods between different product classes.

**Run:**
```bash
php q2-inheritance/index.php
```

### Output

Paste the actual output from your Q2 terminal here.

### $name, $sku and Overriding getSku()

The name property is protected, so it can be accessed by the Product class and its child classes, including SmartPhone.

The SKU property is private, so it can only be accessed directly inside the Product class. Child classes cannot access it directly, but they can use the public getSku() method to retrieve it.

When I try to override getSku() inside FoodItem, PHP produces a fatal error because the method is declared final in the Product class. A final method cannot be overridden by a child class.

**Error:** Paste the actual PHP error message from your test here.

---

## Question 3: Polymorphism

A checkout payment system that handles Mobile Money, Card Payment, Cash Payment and Bank Transfer using one checkout() function.

**Run:**
```bash
php q3-polymorphism/index.php
```

### Output

```text
CHECKOUT PAYMENT SYSTEM
-----------------------

Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card Payment ending in 3456 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash Payment | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50

Testing invalid mobile money number:
Invalid number rejected: Phone number must be 10 digits starting with 0.
```

### How checkout() Works and Adding a Gift Voucher

The checkout() function uses polymorphism. Each payment class implements the PaymentMethod interface and provides its own getName() and getFee() methods.

The checkout() function accepts any object that implements PaymentMethod. It does not need to check the specific payment class because each object provides its own payment name and fee.

To add a gift voucher, I would create a GiftVoucher class that implements the PaymentMethod interface and defines its own getName() and getFee() methods.

I would not need to change the existing checkout() function because it already accepts any payment object that implements PaymentMethod.

---

## Question 4: Abstraction

A report exporting system that generates student score reports in CSV and Markdown formats.

**Run:**
```bash
php q4-abstraction/index.php
```

### Output

The date shown below depends on the date when the program is run.

```text
CSV REPORT
----------

Name,Course,Score
Ama,DCIT 201,85
Kojo,STAT 111,78
Yaw,DCIT 207,92
Total records: 3
Generated on [current date]

MARKDOWN REPORT
---------------

# Student Scores
| Name | Course | Score |
| --- | --- | --- |
| Ama | DCIT 201 | 85 |
| Kojo | STAT 111 | 78 |
| Yaw | DCIT 207 | 92 |
Total records: 3
Generated on [current date]

SAVING REPORTS
--------------

CSV saved to: [output folder]/student_scores.csv
Markdown saved to: [output folder]/student_scores.md

TESTING ABSTRACT CLASS
----------------------

ReportExporter cannot be instantiated because it is abstract.
```

### Generated Files

The program creates and saves:

- `q4-abstraction/output/student_scores.csv`
- `q4-abstraction/output/student_scores.md`

### Final, Abstract, Interface and Trait

The export() method is final to ensure that all exporters follow the same report-generation process. Child classes cannot change this process.

The formatHeader() and formatRow() methods are abstract because different exporters need different formatting styles. For example, CsvExporter separates values with commas, while MarkdownExporter creates a Markdown table.

**Interface (Exportable):** Defines the methods that every report exporter must provide, including export() and getFileExtension().

**Abstract class (ReportExporter):** Provides the common report-generation process and requires child classes to implement their own formatting methods.

**Trait (Timestampable):** Provides reusable code for adding the report generation date using the stamp() method.

---

## AI Tools Used

I used ChatGPT as an AI assistance tool to help me understand the assignment requirements, explain PHP object-oriented programming concepts, identify and correct coding errors, and organize my README documentation.

I reviewed and tested the code while completing the assignment.


## Conclusion

This assignment helped me understand and apply the four main principles of object-oriented programming in PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction
