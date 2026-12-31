<?php
    class Group {
        private int $id;
        private string $name;
        private string $description;

        public function __construct(int $id, string $name, string $description){
            $this -> id = $id; 
            $this -> name = $name; 
            $this -> description = $description; 
        }

        public function __get($name){
            if(property_exists($this, $name)){
                return $this -> $name;
            }
            return "error";
        }

        public function __set($name, $value){
            if(property_exists($this, $name)){
                $this -> $name = $value;
            }
        }
    }
?>