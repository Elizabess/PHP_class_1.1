<?php
declare(strict_types=1);

class Student
{
    public string $name;
    public int $age;

    public function study(): string
    {
        return $this->name . " учится.";
    }

    public function rest(): string
    {
        return $this->name . " отдыхает.";
    }
}

class Car
{
    public string $brand;
    public string $color;

    public function drive(): string
    {
        return "Машина " . $this->brand . " едет.";
    }

    public function stop(): string
    {
        return "Машина " . $this->brand . " остановилась.";
    }
}

class TV
{
    public string $brand;
    public int $screenSize;

    public function turnOn(): string
    {
        return "Телевизор " . $this->brand . " включён.";
    }

    public function changeChannel(): string
    {
        return "Телевизор " . $this->brand . " переключает канал.";
    }
}

$student = new Student();
$student->name = "Аня";
$student->age = 12;

$car = new Car();
$car->brand = "Toyota";
$car->color = "чёрный";

$tv = new TV();
$tv->brand = "Samsung";
$tv->screenSize = 55;

echo $student->study() . PHP_EOL;
echo $student->rest() . PHP_EOL;

echo $car->drive() . PHP_EOL;
echo $car->stop() . PHP_EOL;

echo $tv->turnOn() . PHP_EOL;
echo $tv->changeChannel() . PHP_EOL;