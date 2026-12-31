<?php 
    class DeviceGroup {
        private int $device_id; 
        private int $group_id;
        
        public function __construct(int $d_id, int $g_id){
            $this -> device_id = $d_id;
            $this -> group_id = $g_id;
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