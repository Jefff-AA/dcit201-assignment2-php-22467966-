
# DCIT 201 – Assignment 2
## Object-Oriented Programming Principles in PHP

**Name:** Jephthah Akunnor Annor  
**Student ID:** 22467966
**GitHub Repository:** https://github.com/Jefff-AA/dcit201-assignment2-php-22467966-.git

## Question 1: Encapsulation

- How to run <br>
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

### Explanation: Private vs Readonly

Private: A private property can only be accessed directly within the class where it is declared. It protects data from being accessed or modified directly outside the class. <br>
Readonly: A readonly property can be accessed from outside the class, but it cannot be reassigned after it has been initialized.

*Why is studentId public readonly while scores is private?:* <br>
The studentId property is public readonly because other parts of the program need to access the student's ID, but the ID must not change after the record is created. <br>
The scores property is private because scores should only be added through the addScore() method. This ensures that every score is validated before being stored and prevents unauthorized modification.

### AI Usage
I used ChatGPT as an during this assignment. It helped me understand object-oriented programming concepts in PHP, provided guidance on writing and structuring my code, explained how different methods and properties work, and assisted me in identifying and correcting programming errors. I also used it to understand the requirements and test my solutions. I reviewed the code and used the explanations to improve my understanding of the concepts.
