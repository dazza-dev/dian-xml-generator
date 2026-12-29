<?php

namespace DazzaDev\DianXmlGenerator\Models\CreditNote;

class SupportAdjustmentNote extends CreditNote
{
    protected const CORRECTIONS = 'adjustment-notes';

    public function __construct(array $data = [])
    {
        parent::__construct($data);

        $this->setDocumentType('95');
        $this->setProfileId('DIAN 2.1: Nota de ajuste al documento soporte en adquisiciones efectuadas a sujetos no obligados a expedir factura o documento equivalente');
    }
}
