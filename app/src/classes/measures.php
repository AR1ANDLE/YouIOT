<?php
use DateTimeImmutable;
class Measure
{
    private int $id;
    private float $value;
    private DateTimeImmutable $recordedAt;
    private int $sensor_id;

    public function __construct(int $id, float $value, DateTimeImmutable $recordedAt, int $sensor_id)
    {
        $this -> id = $id;
        $this -> value = $value;
        $this -> recordedAt = $recordedAt;
        $this -> sensor_id = $sensor_id;
    }
    
    public function __get($name){
        if(property_exists($this, $name)){
            return $this -> $name;
        }
        return 'error to be implemented';
    }

    public function __set($name, $value){
        if(property_exists($this, $name)){
            $this -> $name = $value;
        }
    }
}
?>