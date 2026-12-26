<?php
declare(strict_types=1);

// Name: Jephthah Akunnor Annor
// Student ID: 22467966
// Question 3: Polymorphism

// Network enum
enum Network: string
{
    case MTN = "MTN";
    case Telecel = "Telecel";
    case AirtelTigo = "AirtelTigo";
}

// Payment interface
interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}

// Mobile Money class
class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Phone number must be 10 digits starting with 0."
            );
        }
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money (" . $this->phone . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}

// Card Payment class
class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
    }

    public function getName(): string
    {
        return "Card Payment ending in "
            . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}

// Cash Payment class
class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash Payment";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

// Bank Transfer class
class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName
    ) {
    }

    public function getName(): string
    {
        return "Bank Transfer (" . $this->bankName . ")";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}

// Checkout function
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Amount: GHS " . number_format($amount, 2)
        . " | Method: " . $method->getName()
        . " | Fee: GHS " . number_format($fee, 2)
        . " | Total: GHS " . number_format($total, 2);
}
