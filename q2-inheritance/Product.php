<?php
declare(strict_types=1);

// Name: Jephthah Akunnor Annor
// Student ID: 22467966
// Question 2: Inheritance

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return $this->name . " (" . $this->sku . ") - GHS "
            . number_format($this->price, 2);
    }

    public function applyDiscount(float $percent): void
    {
        $this->price -= $this->price * ($percent / 100);
    }
}

// FoodItem class
class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Expiry Date: " . $this->expiryDate;
    }
}

// ElectronicItem class
class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Warranty: " . $this->warrantyMonths . " months";
    }
}

// SmartPhone class
class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Storage: " . $this->storageGB . "GB";
    }
}
