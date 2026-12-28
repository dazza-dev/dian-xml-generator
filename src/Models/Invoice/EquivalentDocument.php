<?php

namespace DazzaDev\DianXmlGenerator\Models\Invoice;

class EquivalentDocument extends InvoiceBase
{
    /**
     * Software manufacturer: name, company and software
     */
    private array $softwareManufacturer = [];

    /**
     * Buyer benefits: code, name and points
     */
    private array $buyerBenefits = [];

    /**
     * Point of sale: plate, location, cashier, type, sale_code and subtotal
     */
    private array $pointOfSale = [];

    /**
     * Equivalent document constructor
     */
    public function __construct(array $data = [])
    {
        // Document type
        $this->setDocumentType('20');

        // Profile ID
        $this->setProfileId('DIAN 2.1: Documento Equivalente POS');

        parent::__construct($data);
    }

    /**
     * Get software manufacturer
     */
    public function getSoftwareManufacturer(): array
    {
        return $this->softwareManufacturer;
    }

    /**
     * Set software manufacturer
     */
    public function setSoftwareManufacturer(array $softwareManufacturer): void
    {
        $this->softwareManufacturer = $softwareManufacturer;
    }

    /**
     * Get buyer benefits
     */
    public function getBuyerBenefits(): array
    {
        return $this->buyerBenefits;
    }

    /**
     * Set buyer benefits
     */
    public function setBuyerBenefits(array $buyerBenefits): void
    {
        $this->buyerBenefits = $buyerBenefits;
    }

    /**
     * Get point of sale
     */
    public function getPointOfSale(): array
    {
        return $this->pointOfSale;
    }

    /**
     * Set point of sale
     */
    public function setPointOfSale(array $pointOfSale): void
    {
        $this->pointOfSale = $pointOfSale;
    }

    /**
     * Get array representation
     */
    public function toArray(): array
    {
        return parent::toArray() + [
            'software_manufacturer' => $this->getSoftwareManufacturer(),
            'buyer_benefits' => $this->getBuyerBenefits(),
            'point_of_sale' => $this->getPointOfSale(),
        ];
    }
}
