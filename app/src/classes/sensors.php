<? 
    class Sensor {
        private int $id;
        private string $name;
        private string $type;
        private string $unit;
        private int $device_id;

        public function __construct($id, $name, $type, $unit, $device_id){
            $this -> id = $id;
            $this -> name = $name;
            $this -> type = $type;
            $this -> unit = $unit;
            $this -> device_id = $device_id;
        }

        public function __get($name){
            if(property_exists($this, $name)){
                return $this -> $name;
            }
            return "property error";
        }

        public function __set($name, $value){
            if(property_exists($this, $name)){
                $this -> $name = $value;
            }
        }

    }