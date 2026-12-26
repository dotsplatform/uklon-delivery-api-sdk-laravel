<?php
/**
 * Description of Address.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bogdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\Uklon\Client\Resources\Order;

use Dots\Data\DTO;
use Dots\Uklon\Client\Resources\Consts\DisabilityType;

class Driver extends DTO
{
    protected float $rating;

    protected int $marks_count;

    protected ?DisabilityType $disability_type = null;

    protected string $image_url;

    protected int $registered_at;

    protected int $completed_orders;

    protected string $name;

    protected string $phone;

    /**
     * An unknown disability type is read as null: it must not stop the whole order from being read.
     */
    public static function fromArray(array $data): static
    {
        $data['disability_type'] = self::resolveDisabilityType($data['disability_type'] ?? null);

        return parent::fromArray($data);
    }

    private static function resolveDisabilityType(mixed $disabilityType): ?string
    {
        if ($disabilityType instanceof DisabilityType) {
            return $disabilityType->value;
        }

        if (! is_string($disabilityType)) {
            return null;
        }

        return DisabilityType::tryFrom($disabilityType)?->value;
    }

    public function getRating(): float
    {
        return $this->rating;
    }

    public function getMarksCount(): int
    {
        return $this->marks_count;
    }

    public function getDisabilityType(): ?DisabilityType
    {
        return $this->disability_type;
    }

    public function getImageUrl(): string
    {
        return $this->image_url;
    }

    public function getRegisteredAt(): int
    {
        return $this->registered_at;
    }

    public function getCompletedOrders(): int
    {
        return $this->completed_orders;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }
}
