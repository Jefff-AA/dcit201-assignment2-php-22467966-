
# DCIT 201 – Assignment 2
## Object-Oriented Programming Principles in PHP

**Name:** Jephthah Akunnor Annor  
**Student ID:** 22467966 <br>
**GitHub Repository:** https://github.com/Jefff-AA/dcit201-assignment2-php-22467966-.git

## Question 1: Encapsulation

- How to run: <br>
Open the terminal inside the q1-encapsulation folder and run: php index.php

### Program Output

===== STUDENT ACADEMIC RECORD ===== <br>
Student ID: 22467966 <br>
Student Name: Jephthah Akunnor Annor

===== ADDING SCORES ===== <br>
bool(true) <br>
bool(true) <br>
bool(true)

===== TESTING INVALID SCORES ===== <br>
Score above 100: bool(false) <br>
Duplicate course: bool(false) <br>
Bad course code: bool(false)

===== ACADEMIC SUMMARY ===== <br>
Number of courses: 3 <br>
Average score: 85 

===== STUDENT GRADES ===== <br>
DCIT 201: A <br>
MATH 223: B+ <br>
STAT 221: A <br>
DCIT 203: N/A <br>

===== TESTING EMPTY NAME ===== <br>
Error: Name cannot be empty.

===== TESTING PRIVATE PROPERTY ===== <br>
Error: Cannot access private scores.

===== TESTING READONLY PROPERTY ===== <br>
Error: Cannot change readonly student ID.

===== TEST COMPLETE =====

### Explanation: 
Private: A private property can only be accessed directly within the class where it is declared. It protects data from being accessed or modified directly outside the class. <br>
Readonly: A readonly property can be accessed from outside the class, but it cannot be reassigned after it has been initialized.

*Why is studentId public readonly while scores is private?:* <br>
The studentId property is public readonly because other parts of the program need to access the student's ID, but the ID must not change after the record is created. <br>
The scores property is private because scores should only be added through the addScore() method. This ensures that every score is validated before being stored and prevents unauthorized modification.

## Question 2: Inheritance

- How to run: <br>
Open the terminal inside the q2-inheritance folder and run: php index.php

### Program Output

===== CAMPUS SHOP PRODUCTS ===== 

===== PRODUCT SUMMARIES ===== <br>
Red Eagle Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-01-15 <br>
Plantain Chips 500g (FD-002) - GHS 25.00 | Expiry Date: 2027-12-30 <br>
HP Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months <br>
Iphone 13 (SP-001) - GHS 3,500.00 | Warranty: 12 months | Storage: 256GB

===== FOOD EXPIRY CHECK ===== <br>
Red Eagle Rice expired: bool(true) <br>
Plantain Chips expired: bool(false) 

===== SMARTPHONE DISCOUNT ===== <br>
Original price: GHS 3,500.00 <br>
Price after 10% discount: GHS 3,150.00 <br>
Iphone 13 (SP-001) - GHS 3,150.00 | Warranty: 12 months | Storage: 256GB

===== INHERITANCE TEST =====<br>
Is SmartPhone a Product? bool(true) <br>
Is SmartPhone an ElectronicItem? bool(true) <br>
Parent class of SmartPhone: ElectronicItem <br>
===== TEST COMPLETE =====

### Explanation:
*Why can SmartPhone access $this->name but not $this->sku?* <br>
The name property is declared as protected in the Product class. This means it can be accessed by the Product class and its subclasses, including SmartPhone. <br>
The sku property is declared as private in the Product class. This means it can only be accessed directly inside the Product class. SmartPhone cannot access it directly because it is a subclass.However, SmartPhone can access the SKU through the public getSku() method inherited from Product.

*Override Error:* <br>
Fatal error: Cannot override final method Product::getSku() in C:\Users\jepht\OneDrive\Desktop\dcit201-assignment2-php-22467966\q2-inheritance\Product.php on line 51

This happens because the getSku() method was declared final in the Product class.
The final keyword prevents child classes from overriding that method. This ensures that all subclasses use the original getSku() implementation from Product.


---

## Question 3: Polymorphism

- How to run: <br>
Open the terminal inside the q1-encapsulation folder and run: php index.php

### Program Output
===== CHECKOUT PAYMENT METHODS ===== 

Amount: GHS 200.00 | Method: MTN Mobile Money (0241262967) | Fee: GHS 2.00 | Total: GHS 202.00 <br>
Amount: GHS 200.00 | Method: Card Payment ending in 3456 | Fee: GHS 5.00 | Total: GHS 205.00 <br>
Amount: GHS 200.00 | Method: Cash Payment | Fee: GHS 0.00 | Total: GHS 200.00 <br>
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

===== TOTAL PAYMENT FEES =====<br>
Total fees: GHS 10.50

===== INVALID PHONE NUMBER TEST ===== <br>
Error: Phone number must be 10 digits starting with 0.

===== TEST COMPLETE =====

### Explantion:
The checkout() function accepts a PaymentMethod interface as its parameter. Each payment class implements this interface and provides its own implementation of the getName() and getFee() methods. <br>
When checkout() receives a payment object, it automatically calls the methods belonging to that particular object. For example, MobileMoney charges 1%, CardPayment charges 2.5%, CashPayment has no fee, and BankTransfer charges a flat fee of GHS 3.50.

*To add a new payment method such as a gift voucher:* <br>
To support a gift voucher, I would create a new GiftVoucher class that implements the PaymentMethod interface.
The new class would provide its own getName() and getFee() methods according to the gift voucher's payment rules.
I would not need to change the existing checkout() function or modify the existing payment classes because they already follow the PaymentMethod interface.This makes the program flexible and easier to maintain.

## Question 4: Abstraction
- How to run: <br>
Open the terminal inside the q1-encapsulation folder and run: php index.php

### Program Output
===== STUDENT SCORE REPORTS =====

===== CSV REPORT ===== <br>
Student ID,Name,Score <br>
22467966,Jephthah AkunnorAnnor,95 <br>
22467967,Kinsley Mawuli,85 <br>
22467968,Ronald Calvin,79 <br>
Number of records: 3 <br>
Generated on 2026-12-26 <br>

===== MARKDOWN REPORT ===== <br>
# Student Scores Report 

| Student ID | Name | Score | <br>
| --- | --- | --- | <br>
| 22467966 | Jephthah AkunnorAnnor | 95 | <br>
| 22467967 | Kinsley Mawuli | 85 | <br>
| 22467968 | Ronald Calvin | 79 | <br>
Number of records: 3 <br>
Generated on 2026-12-26

===== SAVING REPORTS ===== <br>
CSV file saved: C:\Users\jepht\OneDrive\Desktop\dcit201-assignment2-php-22467966\q4-abstraction/output/student_scores.csv <br>
Markdown file saved: C:\Users\jepht\OneDrive\Desktop\dcit201-assignment2-php-22467966\q4-abstraction/output/student_scores.md

===== ABSTRACT CLASS TEST ===== <br>
Error: Cannot instantiate ReportExporter because it is abstract.

===== TEST COMPLETE =====
 
 ### Explanation:
 1. Why is "export()" final while "formatHeader()" and "formatRow()" are abstract? <br>
The "export()" method is final to ensure all exporters follow the same process of generating the header, rows and footer. The "formatHeader()" and "formatRow()" methods are abstract because each exporter needs its own formatting style.

 2. Compare the interface, abstract class and trait: <br>
- *Interface ("Exportable"):* Defines the methods every exporter must implement. <br>
- *Abstract class ("ReportExporter"):* Provides shared properties and methods, including the main export process. <br>
- *Trait ("Timestampable"):* Provides the reusable "stamp()" method for adding the generation date.

### AI Usage
I used ChatGPT as an during this assignment. It helped me understand object-oriented programming concepts in PHP, provided guidance on writing and structuring my code, explained how different methods and properties work, and assisted me in identifying and correcting programming errors. I also used it to understand the requirements and test my solutions. I reviewed the code and used the explanations to improve my understanding of the concepts.