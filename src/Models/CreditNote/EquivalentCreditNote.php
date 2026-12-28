<?php

namespace DazzaDev\DianXmlGenerator\Models\CreditNote;

class EquivalentCreditNote extends CreditNote
{
    /**
     * List of correction reasons
     */
    protected const CORRECTIONS = 'equivalent-note-corrections';

    /**
     * Equivalent document credit note constructor
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);

        $this->setDocumentType('94');
        $this->setProfileId('DIAN 2.1: Nota de ajuste crédito al documento equivalente');
    }
}
