<?php

namespace App\Entity;

class Client
{
    public function __construct(
        private ?string $name=null,
        private ?string $surname=null,
        private ?int $age=null,
        private ?string $city=null,
        private ?string $country=null,
        private ?string $email=null,
        private ?string $phone=null,
    ) {}

    public function setName(string $name): Client {
        $this->name = $name;
        return $this;
    }
    
    public function getName(): string {
        return $this->name;
    }
    
    public function setSurname(string $surname): Client {
        $this->surname = $surname;
        return $this;
    }
    
    public function getSurname(): string {
        return $this->surname;
    }
    
    public function setAge(int $age): Client {
        $this->age = $age;
        return $this;
    }
    
    public function getAge(): int {
        return $this->age;
    }
    
    public function setCity(string $city): Client {
        $this->city = $city;
        return $this;
    }
    
    public function getCity(): string {
        return $this->city;
    }
    
    public function setCountry(string $country): Client {
        $this->country = $country;
        return $this;
    }
    
    public function getCountry(): string {
        return $this->country;
    }
    
    public function setEmail(string $email): Client {
        $this->email = $email;
        return $this;
    }
    
    public function getEmail(): string {
        return $this->email;
    }
    
    public function setPhone(string $phone): Client {
        $this->phone = $phone;
        return $this;
    }
    
    public function getPhone(): string {
        return $this->phone;
    }
}   