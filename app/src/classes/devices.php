<?php
enum DeviceStatus: string
{
    case Enligne = "En ligne";
    case Horsligne = "Hors ligne";

    case EnMaintenance = "En maintenance";
}
class Device implements Entity
{
    private ?int $id;
    private string $name;
    private string $serial;
    private DeviceStatus $status;

    public function __construct($id, $name, $serial, $status)
    {
        $this->id = $id;
        $this->name = $name;
        $this->serial = $serial;
        $this->status = $status;
    }

    public function __get($name)
    {
        if (property_exists($this, $name)) {
            return $this->$name;
        }
        return "property error to be implemented";
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'adresse' => $this->adresse,
            'description' => $this->description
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
?>