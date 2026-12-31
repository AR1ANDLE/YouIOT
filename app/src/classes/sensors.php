<?
class Sensor implements Entity
{
    private int $id;
    private string $name;
    private string $type;
    private string $unit;

    public function __construct($id, $name, $type, $unit)
    {
        $this->id = $id;
        $this->name = $name;
        $this->type = $type;
        $this->unit = $unit;
    }

    public function __get($name)
    {
        if (property_exists($this, $name)) {
            return $this->$name;
        }
        return "property error";
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'type' => $this->type,
            'unit' => $this->unit
        ];
    }

    public function setID(int $id): void
    {
        $this->id = $id;
    }
    public function getID(): int
    {
        return $this->id;
    }

}