
# DCIT 201 – Assignment 2
## Object-Oriented Programming Principles in PHP

**Name:** Jephthah Akunnor Annor  
**Student ID:** 22467966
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

### AI Usage
I used ChatGPT as an during this assignment. It helped me understand object-oriented programming concepts in PHP, provided guidance on writing and structuring my code, explained how different methods and properties work, and assisted me in identifying and correcting programming errors. I also used it to understand the requirements and test my solutions. I reviewed the code and used the explanations to improve my understanding of the concepts.
