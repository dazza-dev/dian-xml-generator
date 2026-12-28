<?php

namespace DazzaDev\DianXmlGenerator\Models\Tax;

use DazzaDev\DianXmlGenerator\DataLoader;
use DazzaDev\DianXmlGenerator\Models\LineItem\Unit;

class Tax
{
    /**
     * Tax type
     */
    private TaxType $taxType;

    /**
     * Percent
     */
    private float $percent;

    /**
     * Tax amount
     */
    private float $taxAmount;

    /**
     * Taxable amount
     */
    private float $taxableAmount;

    /**
     * Amount per unit, for taxes without a percentage
     */
    private ?float $perUnitAmount = null;

    /**
     * Units the tax is charged on
     */
    private ?float $baseUnitMeasure = null;

    /**
     * Unit of the base unit measure
     */
    private ?Unit $unit = null;

    /**
     * Tax constructor
     */
    public function __construct(array $data = [])
    {
        $this->initialize($data);
    }

    /**
     * Initialize tax data
     */
    private function initialize(array $data): void
    {
        if (empty($data)) {
            return;
        }

        $this->setTaxType($data['code']);
        $this->setPercent($data['percent'] ?? 0);
        $this->setTaxAmount($data['tax_amount']);
        $this->setTaxableAmount($data['taxable_amount'] ?? 0);

        // Amount per unit
        if (isset($data['per_unit_amount'])) {
            $this->setPerUnit($data['per_unit_amount'], $data['base_unit_measure'], $data['unit_code'] ?? '94');
        }
    }

    /**
     * Get code
     */
    public function getTaxType(): TaxType
    {
        return $this->taxType;
    }

    /**
     * Set code
     */
    public function setTaxType(string $taxTypeCode): void
    {
        $taxType = (new DataLoader('taxes'))->getByCode($taxTypeCode);

        $this->taxType = new TaxType($taxType);
    }

    /**
     * Get percent
     */
    public function getPercent(): float
    {
        return $this->percent;
    }

    /**
     * Set percent
     */
    public function setPercent(float $percent): void
    {
        $this->percent = max(0.0, $percent);
    }

    /**
     * Get tax amount
     */
    public function getTaxAmount(): float
    {
        return $this->taxAmount;
    }

    /**
     * Set tax amount
     */
    public function setTaxAmount(float $taxAmount): void
    {
        $this->taxAmount = max(0.0, $taxAmount);
    }

    /**
     * Get taxable amount
     */
    public function getTaxableAmount(): float
    {
        return $this->taxableAmount;
    }

    /**
     * Set taxable amount
     */
    public function setTaxableAmount(float $taxableAmount): void
    {
        $this->taxableAmount = max(0.0, $taxableAmount);
    }

    /**
     * Get amount per unit
     */
    public function getPerUnitAmount(): ?float
    {
        return $this->perUnitAmount;
    }

    /**
     * Get units the tax is charged on
     */
    public function getBaseUnitMeasure(): ?float
    {
        return $this->baseUnitMeasure;
    }

    /**
     * Get unit of the base unit measure
     */
    public function getUnit(): ?Unit
    {
        return $this->unit;
    }

    /**
     * Set amount per unit and the units it is charged on
     */
    public function setPerUnit(float $perUnitAmount, float $baseUnitMeasure, string $unitCode): void
    {
        $this->perUnitAmount = $perUnitAmount;
        $this->baseUnitMeasure = $baseUnitMeasure;
        $this->unit = new Unit((new DataLoader('units'))->getByCode($unitCode));
    }

    /**
     * Convert tax to array
     */
    public function toArray(): array
    {
        return [
            'tax_type' => $this->taxType->toArray(),
            'percent' => $this->percent,
            'tax_amount' => $this->taxAmount,
            'taxable_amount' => $this->taxableAmount,
            'per_unit_amount' => $this->perUnitAmount,
            'base_unit_measure' => $this->baseUnitMeasure,
            'unit' => $this->unit?->toArray(),
        ];
    }
}
