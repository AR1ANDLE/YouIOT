<?php
class Location
{
    private int $id;
    private string $name;
    private string $adresse;
    private string $description;

    public function __construct(int $id, string $name, string $adresse, string $description)
    {
        $this->id = $id;
        $this->name = $name;
        $this->adresse = $adresse;
        $this->description = $description;
    }

    public function __get(string $name)
    {
        if (property_exists($this, $name)) {
            return $this->$name;
        }
        return 'property error to be implemented';
    }

    public function __set(string $name, mixed $value)
    {
        if (property_exists($this, $name)) {
            $this->$name = $value;
        }
    }
}

?>