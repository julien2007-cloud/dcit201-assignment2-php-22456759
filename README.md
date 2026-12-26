# DCIT 201 Assignment 2: Object-Oriented Programming Principles in PHP

- **Name:** ADDY JULIEN OBOE
- **Student ID:** 22456759
- **Repository:** https://github.com/julien2007-cloud/dcit201-assignment2-php-22456759

## How to run

You need PHP 8.1 or newer. Start each command from the top folder of the repository.

| Question | Command |
|---|---|
| 1. Encapsulation | `php q1-encapsulation/index.php` |
| 2. Inheritance | `php q2-inheritance/index.php` |
| 3. Polymorphism | `php q3-polymorphism/index.php` |
| 4. Abstraction | `php q4-abstraction/index.php` |

Question 4 also saves its two reports in `q4-abstraction/output`.

## Question 1: Encapsulation

### Output of Question 1

```text
--- New record ---
ID: 10987654
Name: Ama Mensah
Courses: 0
Average with no scores: 0

--- Valid scores ---
DCIT 201, score 85: added
DCIT 203, score 79.5: added
MATH 223, score 62: added
STAT 221, score 44: added
UGRC 210, score 100: added
DCIT 205, score 0: added

--- Rejected scores ---
DCIT 207, score 100.5: rejected
DCIT 207, score -1: rejected
DCIT 201, score 90: rejected
dcit 207, score 70: rejected
DCIT207, score 70: rejected
DCIT 2070, score 70: rejected

--- Results ---
Courses: 6
Average: 61.75
Score for DCIT 201: 85
Grade for DCIT 201: A
Grade for DCIT 203: B+
Grade for MATH 223: C
Grade for STAT 221: F
Grade for DCIT 999: N/A

--- Every grade boundary ---
80: A
75: B+
70: B
65: C+
60: C
55: D+
50: D
45: E
44: F

--- Changes that must fail ---
Empty name: Name cannot be empty
Short ID: Student ID must be exactly 8 digits
Reading scores: Cannot access private property StudentRecord::$scores
Changing the ID: Cannot modify readonly property StudentRecord::$studentId
After the failed changes: 10987654, Ama Mensah
```

### The difference between private and readonly

`private` controls **who** can use a property. Only code inside the same class can read or change it, but that code can change it as many times as it needs to.

`readonly` controls **how many times** a property can be set. It gets its value once, inside the class, and nothing can change it after that, not even the class itself. It does not hide the value: a `public readonly` property can be read from anywhere.

### Why $studentId is public and readonly while $scores is private

The student ID is safe to show, and other code needs it to identify the record. It must never change once the record has been created. `public readonly` gives exactly that: anyone can read it and nobody can change it, so no `getStudentId()` method is needed.

The scores do have to change, because courses are added over time, so `$scores` cannot be `readonly`. If it were public, any code could write `$record->scores['x'] = 500` and skip the checks on the course code, the range and duplicates. Because it is private, the only way to add a score is `addScore()`, which makes all those checks.

## Question 2: Inheritance

### Output of Question 2

```text
--- Summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.50, expires 2026-12-20
Electric Kettle (EL-001) - GHS 180.00, 12 months warranty
Galaxy A16 (SP-001) - GHS 2,400.00, 24 months warranty, 128GB storage

--- Expired on 2026-12-26? ---
FD-001: no
FD-002: yes
FD-002 on its expiry date: no

--- 10% discount on the phone ---
Galaxy A16 (SP-001) - GHS 2,160.00, 24 months warranty, 128GB storage
getPrice(): 2,160.00
150% discount: Discount must be between 0 and 100

--- A SmartPhone is a Product ---
phone instanceof SmartPhone: yes
phone instanceof ElectronicItem: yes
phone instanceof Product: yes
phone instanceof FoodItem: no
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Why SmartPhone can use $this->name but not $this->sku

`$name` is `protected` in `Product`, so it can be used in `Product` and in every class below it, including `SmartPhone`, which is two levels down. `$sku` is `private`, so only code written inside `Product` can use it. The phone object still has a stock code, but code in `SmartPhone` cannot see it. Trying to read it gives this warning instead of the value:

```text
Warning: Undefined property: SmartPhone::$sku in SmartPhone.php on line 28
```

`SmartPhone` can still get the stock code by calling the public method `getSku()`, which it inherits.

### Overriding getSku() in FoodItem

This method was added to `FoodItem` to test the rule, and then removed:

```php
public function getSku(): string
{
    return 'FAKE-001';
}
```

PHP stopped with this error (folder path shortened):

```text
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 32
```

`getSku()` is `final` in `Product`, which means that no subclass may replace it. PHP finds the problem when it loads the class `FoodItem`, before any line of the test runs, so `try/catch` cannot handle it. This protects the stock code: every product returns the real one, whatever its class.

## Question 3: Polymorphism

### Output of Question 3

```text
--- Checkout ---
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

--- Total of all the fees ---
GHS 10.50

--- Invalid mobile money numbers ---
024123456: Phone number must be 10 digits starting with 0
2412345678: Phone number must be 10 digits starting with 0
02412E4567: Phone number must be 10 digits starting with 0
```

### How checkout() gives different results although its code never changes

`checkout()` only knows that it receives a `PaymentMethod`, so it can rely on `getName()` and `getFee()` being there. Each class has its own version of those two methods. When `checkout()` calls `$method->getFee($amount)`, PHP looks at the actual object while the program is running and uses the version from that object's class. For GHS 200, the same line gives 2.00 for mobile money, 5.00 for a card, 0.00 for cash and 3.50 for a bank transfer.

### Supporting a new payment type

For a gift voucher, I would add one new class, `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`. I would also load its file and create a `GiftVoucher` object where it is used, for example in the array in `index.php`.

I would not need to change `checkout()`, the `PaymentMethod` interface or any of the existing payment classes.

## Question 4: Abstraction

### Output of Question 4

```text
--- CsvExporter ---
Student ID,Name,Lab 1,Lab 2
10987654,"Mensah, Ama",18,16.5
10987655,"Boateng, Kofi",14,19
10987656,"Owusu, Esi",20,17.5
Records: 3. Generated on 2026-12-26
Saved: output/lab-scores.csv

--- MarkdownExporter ---
# DCIT 201 Lab Scores

| Student ID | Name | Lab 1 | Lab 2 |
| --- | --- | --- | --- |
| 10987654 | Mensah, Ama | 18 | 16.5 |
| 10987655 | Boateng, Kofi | 14 | 19 |
| 10987656 | Owusu, Esi | 20 | 17.5 |

Records: 3. Generated on 2026-12-26
Saved: output/lab-scores.md

--- Cases that must fail ---
ReportExporter: Cannot instantiate abstract class ReportExporter
No rows: There are no rows to export
```

### Why export() is final while formatHeader() and formatRow() are abstract

The steps of an export are the same for every format: the header, one line for each row, then the footer. `export()` contains those steps, and `final` stops a subclass from changing their order or leaving one out.

The look of a header or a row is different for each format, so `ReportExporter` cannot write those methods itself. Making them `abstract` forces every exporter to supply its own version. This keeps the shared steps in one place and leaves only the formatting to the subclasses.

### The roles of the interface, the abstract class and the trait

| Part | Role in this solution |
|---|---|
| `Exportable` (interface) | Says what an exporter can do, without any code. `saveReport()` depends only on this, so it can save anything that implements it. |
| `ReportExporter` (abstract class) | Holds what all the exporters share: the title, the date, the footer and the steps in `export()`. It is unfinished, so it cannot be instantiated. |
| `Timestampable` (trait) | Adds the small, reusable `stamp()` method. Any class could use it, even one that has nothing to do with reports. |

A class can extend only one parent class, but it can implement many interfaces and use many traits.

## Use of AI tools

I used an AI tool, Claude Code,to understand the concepts.
