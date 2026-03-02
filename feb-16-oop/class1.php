<?php 
// Defining a simple class (blueprint)
class User {
  // Properties (attributes)
  public $name;
  public $email;

  // Method (function inside the class)
  function sayHello() {
    echo "Hello, I'm {$this->name}!";
  }
}

// Creating an object instance
$user1 = new User();
$user1->name = "Jose";
$user1->sayHello();  // Output: Hello, I'm Alice!
?>