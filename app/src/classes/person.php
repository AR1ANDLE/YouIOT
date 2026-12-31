<?php
    class Person implements Entity {
        private int $id;
        private string $first_name;
        private string $last_name;
        private string $email;
        private string $password;

        public function __construct($id, $first_name, $last_name, $email, $password){
            $this -> id = $id;
            $this -> first_name = $first_name;
            $this -> last_name = $last_name;
            $this -> email = $email;
            $this -> password = $password;
        }

        public function __get($name){
            if(property_exists($this, $name)){
                return $this -> $name;
            } else {
                return "error to throw from error class";
            }
        }

        public function setID(int $id): void {
            $this -> id = $id;
        }

        public function toArray(): array {
            return [
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'password' => $this->password
            ];
        }
    }
?>