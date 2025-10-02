<?php
echo "\n=== PHP OOP Coding Test (Set 8 – OOP Only) ===\n";

/*
Q1. Class Student
Create a Student class with properties: name, grade.
Add a method promote() that increases grade by 1.
*/

class Student{
    public function __construct(public $name, public $grade){}
    public function promote(){
        $this->grade += 1;
    }
}

/*
Q2. Class Car
Create a Car class with properties: brand, fuel.
Add methods drive($km) → reduces fuel, refuel($liters).
Ensure fuel never goes below 0.
*/

class Car{
    public function __construct(public $brand, public $fuel){

    }
    public function drive($km){
        if($this->fuel > 1){
            $this->fuel -= 1;
        }else{
            return "Not enough fuel";
        }
    }
    public function refuel($liters){
        $this->fuel += $liters;
    }
}

/*
Q3. Class Library & Book
- Create a Book class with title and author.
- Create a Library class that can add books and list them.
*/
class Book{
    public function __construct(public $title, public $author){}

}

class Library{
    public $books = [];
    public function addBooks($bookTitle,$bookAuthor){
        $this->books[$bookTitle] = $bookAuthor;
    }

    public function getList(){
        foreach($this->books as $bookName => $authorName){
            echo "$bookName => $authorName \n";
        }
    }


}
$book1 = new Book("The shadow","John Doe");
$book2 = new Book("Fills of Sea","Shuko boss");
$libs = new Library();
$libs->addBooks($book1->title,$book1->author);
$libs->addBooks($book2->title,$book2->author);
$libs->getList();
/*
Q4. Inheritance (Shape)
Create an abstract class Shape with method area().
Implement subclasses Circle (radius) and Rectangle (width, height).
*/
abstract Class Shape{
    public abstract function area();
}

class Circle extends Shape{
    public function area($r){
        return 3.1416 * ($r * $r);
    }
}
$c1 = new Circle();
echo $c1->area(23);
/*
Q5. Class ShoppingCart
Create a ShoppingCart class where you can:
- addItem($name,$price)
- total()
- removeItem($name)
*/
class ShoppingCart{
    public $items = [];
    public $total = 0;

    public function addItem($name,$price){
        $this->items[$name] = $price;
    }
    public function removeItem($name){
        unset($this->items[$name]);
    }
    public function total(){
        foreach($this->items as $productName => $price){
            $this->total += $price;
        }
        return $this->total;
    }
}

$cart = new ShoppingCart();


$cart->addItem("Egg",10);
$cart->addItem("Fish",32);


$cart->removeItem("Fish");
$cart->addItem("Fish",32);
echo $cart->total();

/*
Q6. Class BankAccount (Encapsulation)
Make balance private.
Provide deposit($amt), withdraw($amt), getBalance().
Ensure withdrawal can’t exceed balance.
*/
class BankAccount{
    private $balance= 0;

    public function deposit($amt){
        $this->balance += $amt;
    }
    public function withdraw($amt){
        if($this->balance > $amt){
            $this->balance -= $amt;
        }else{
            return "Not enough balance";
        }
    }

    public function getBalance(){
        return $this->balance;
    }
}

/*
Q7. Class Employee (Polymorphism)
- Base class Employee with name, salary.
- Subclass Manager adds bonus.
- Override method getSalary() to include bonus.
*/
class Employee{
    public function __construct(public $name, public $salary){}
    public function getSalary(){
        return $this->salary;
    }
}
class Manager extends Employee{
    public function __construct(public $name, public $salary, public $bonus){
        parent::__construct($name, $salary);
    }
    public function getSalary(){
        return $this->salary + $this->bonus;
    }
}

/*
Q8. Interface Logger
Define a Logger interface with log($msg).
Implement FileLogger (writes to file) and ConsoleLogger (prints).
*/
interface Logger{
    public function log($msg)
}
class FileLogger implements Logger{
    public function log($msg){
        echo "logging";
    }
}
class ConsoleLogger implements Logger{
    public function log($msg){
        echo "logging";
    }
}

/*
Q9. Trait Timestampable
Create a trait Timestampable with property createdAt.
Any class using it should automatically set createdAt
to current time on __construct().
*/
trait Timestampable{
    public $createdAt = date("h:i:s");
}
class DemoClass{
    use Timestampable;

    public function __construct(){
        $this->createdAt = date("h:i:s");
    }
}


/*
Q10. Singleton Database
Create a Database class that ensures only one instance exists.
Add a method query($sql) that just echoes "Running: $sql".
*/
class Database{
    public function query($sql){
        echo "Running: $sql";
    }
}
echo "\n=== End of OOP Test ===\n";
?>
