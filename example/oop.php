<?php
class Person {
}

$person = new Person();

class Person2 {
   protected $firstName;
   protected $lastName;
   public function __construct($firstName, $lastName) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
   }
}

class Person3 {
    public function __construct(protected $firstName, protected $lastName) {
    }
}

class Person4 {
    private $name;

    public function setName($name){
        if(!is_string($name)){
            throw new Exception('$name must be a string!');
        }
        $this->name = $name;
    }

    public function getName(){
        return $this->name;
    }
}

class Person5 {
    public function __construct(
        public readonly string $firstName, 
        public readonly string $lastName
    ) {
    }
}

class Person6 {
    public string $firstName;
    public string $lastName;

    public function __construct($firstName, $lastName){
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    public static function create(...$params) {
        return new self($params[0], $params[1]);
    }
}

$person6 = Person6::create('Mike', 'Taylor');

class Greeting1 {
  public static function welcome() {
    echo "Hello World!<br>";
  }
}

Greeting1::welcome();

class Greeting2 {
  public static function welcome() {
    echo "Hello World!<br>";
  }

  public function __construct() {
    static::welcome();
  }
}
new Greeting2();

class Connection {
  const MAX_USER = 100;
}
echo Connection::MAX_USER . "<br>";

interface Animal {
  public function makeSound();
}

class Cat implements Animal {
  public function makeSound() {
    echo "Meow<br>";
  }
}
$animal = new Cat();
$animal->makeSound();

trait HelloWorld {
    public function sayHello() {
        echo 'Hello World!' . "<br>";
    }
}

class Greetings {
    use HelloWorld;
}
$object = new Greetings();
$object->sayHello();