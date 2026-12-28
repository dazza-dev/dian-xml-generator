<?php

namespace DazzaDev\DianXmlGenerator\Models\DebitNote;

class EquivalentDebitNote extends DebitNote
{
    /**
     * List of correction reasons
     */
    protected const CORRECTIONS = 'equivalent-note-corrections';

    /**
     * Equivalent document debit note constructor
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);

        $this->setDocumentType('93');
        $this->setProfileId('DIAN 2.1: Nota de ajuste débito al documento equivalente');
    }
}
