<?php
use DateTimeImmutable;
class Measure implements Entity
{
    private int $id;
    private float $value;
    private DateTimeImmutable $recordedAt;
    private int $sensor_id;

    public function __construct(int $id, float $value, DateTimeImmutable $recordedAt, int $sensor_id)
    {
        $this->id = $id;
        $this->value = $value;
        $this->recordedAt = $recordedAt;
    }

    public function __get($name)
    {
        if (property_exists($this, $name)) {
            return $this->$name;
        }
        return 'error to be implemented';
    }

    public function setID(int $id): void
    {
        $this->id = $id;
    }

    public function toArray(): array
    {
        return [
            'value' => $this->value,
            'recordedAt' => $this->recordedAt,
        ];
    }
    public function getID(): int
    {
        return $this->id;
    }
}
?>