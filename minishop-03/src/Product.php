<?php

declare(strict_types=1);

class Product
{
    public function __construct(
        public string $sku,
        public string $name,
        public int $categoryId,
        public int $price,
        public int $qty
    ) {
    }

    public function lineTotal(): int
    {
        return $this->price * $this->qty;
    }

    // Quy tắc: qty >= 5 => Du; qty >= 2 => Sap het; con lai => Can nhap
    public function stockLevel(): string
    {
        if ($this->qty >= 5) {
            return 'Du';
        }
        if ($this->qty >= 2) {
            return 'Sap het';
        }
        return 'Can nhap';
    }

    // Phuc vu debug
    public function toArray(): array
    {
        return [
            'sku' => $this->sku,
            'name' => $this->name,
            'category_id' => $this->categoryId,
            'price' => $this->price,
            'qty' => $this->qty,
            'line_total' => $this->lineTotal(),
            'stock' => $this->stockLevel(),
        ];
    }
}
