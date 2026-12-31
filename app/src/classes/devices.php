<?php 
    enum DeviceStatus: string {
        case Enligne = "En ligne";
        case Horsligne = "Hors ligne";

        case EnMaintenance = "En maintenance";
    }
    class Device {
        private int $id;
        private string $name;
        private string $serial;
        private DeviceStatus $status;
        private int $location_id;

        public function __construct($id, $name, $serial, $status){
            $this -> id = $id;
            $this -> name = $name;
            $this -> serial = $serial;
            $this -> status = $status;
        }

        public function __get($name) {
            if(property_exists($this, $name)){
                return $this -> $name;
            }
            return "property error to be implemented";
        }
        
        public function __set($name, $value){
            if(property_exists($this, $name)){
                $this -> $name = $value;
            }
        }
    }
?>