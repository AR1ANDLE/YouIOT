<?php

class Location implements Entity
{
    private ?int $id;
    private string $name;
    private string $adresse;
    private string $description;

    public function __construct(
        ?int $id,
        string $name,
        string $adresse,
        string $description
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->adresse = $adresse;
        $this->description = $description;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'adresse' => $this->adresse,
            'description' => $this->description
        ];
    }

    public function __get(string $name)
    {
        if (property_exists($this, $name)) {
            return $this->$name;
        }

        throw new InvalidArgumentException("Unknown property: $name");
    }
    public function getID(): int
    {
        return $this->id;
    }
}