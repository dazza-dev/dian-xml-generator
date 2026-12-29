# FACTURA ELECTRONICA

Estructura de datos para la generación de facturas electrónicas ante la DIAN.

### Encabezados

Datos de la factura como Prefijo y numero de factura etc.

```php
$documentData = [
    'operation_type' => '10',
    'prefix' => 'SETP',
    'number' => '990000001',
    'date' => '2024-01-17 10:30:00-05:00',
    'currency' => 'COP',
    'note' => 'notas de prueba',
    'payment_mean' => '1',
    'company' => ...
];
```

### Emisor

Datos de quien emite el documento electrónico.

```php
'company' => [
    'identification_type' => 31,
    'identification_number' => '123456789',
    'entity_type' => 1,
    'regime' => 49,
    'liability' => 'R-99-PN',
    'name' => 'EMPRESA EJEMPLO S.A.S.',
    'email' => 'contacto@empresa-ejemplo.com',
    'phone' => '3001234567',
    'merchant_registration' => '12345678',
    'address' => 'Carrera 10 # 20-30',
    'city' => '11001',
    'state' => '11',
    'country' => 'CO'
];
```

### Receptor

Datos de quien recibe el documento electrónico.

```php
'customer' => [
    'identification_type' => 13,
    'identification_number' => '987654321',
    'entity_type' => 2,
    'regime' => 49,
    'liability' => 'R-99-PN',
    'name' => 'Juan Pérez',
    'email' => 'juan.perez@email.com',
    'phone' => '3109876543',
    'address' => 'Calle 45 # 67-89',
    'city' => '11001',
    'state' => '11',
    'country' => 'CO'
];
```

### Vendedor (solo para documentos soporte y sus notas de ajuste)

En un documento soporte `company` es el comprador, que es quien lo emite, y `supplier` es el vendedor no obligado a facturar. No lleva `customer`. Un vendedor residente se identifica con NIT (`31`) y necesita el código postal.

```php
'supplier' => [
    'identification_type' => 31,
    'identification_number' => '1020304050',
    'entity_type' => 2,
    'regime' => 49,
    'liability' => 'R-99-PN',
    'name' => 'Juan Pérez',
    'email' => 'juan.perez@email.com',
    'address' => 'Calle 45 # 67-89',
    'city' => '25053',
    'state' => '25',
    'country' => 'CO',
    'postal_code' => '252007'
];
```

### Resolución de factura electronica (solo para facturas y documentos soporte)

Datos de la resolución de facturación electronica asociada en el software (para habilitación siempre son estos).

```php
'numbering_range' => [
    'prefix' => 'SETP',
    'authorized_code' => '18760000001',
    'start_date' => '2019-01-19',
    'end_date' => '2030-01-19',
    'start_number' => '990000000',
    'end_number' => '995000000'
];
```

### Totales

Datos de los totales del documento electrónico.

```php
'totals' => [
    'line_extension_amount' => 8403.36,
    'tax_exclusive_amount' => 8403.36,
    'tax_inclusive_amount' => 10000,
    'prepaid_amount' => 10000,
    'payable_amount' => 10000
];
```

### Pagos

Datos de los pagos asociados al documento electrónico.

```php
'payments' => [
    [
        'amount' => 10000,
        'received_date' => '2024-01-17T10:30:00Z',
        'paid_date' => '2024-01-17T10:30:00Z',
        'payment_method' => '10',
        'payment_reference' => '1234567890'
    ]
];
```

### Impuestos

Impuestos del documento electrónico.

```php
'taxes' => [
    [
        'code' => '01',
        'percent' => 19.0,
        'tax_amount' => 1596.64,
        'taxable_amount' => 8403.36
    ]
];
```

Los impuestos con un valor fijo por unidad (como el de bolsas) van sin porcentaje:

```php
'taxes' => [
    [
        'code' => '22',
        'tax_amount' => 140.00,
        'per_unit_amount' => 70.00, // Valor por unidad
        'base_unit_measure' => 2, // Unidades gravadas
        'unit_code' => '94'
    ]
];
```

### Orden de compra

Para referenciar una orden de compra en la factura.

```php
'order_reference' => [
    'number' => 'purchase_order_number',
    'issue_date' => '2024-01-17T10:30:00Z',
];
```

### Items (productos o servicios del documento)

Datos de las lineas o items del documento electrónico. cada linea incluye impuestos, descuentos o cargos aplicados a nivel de item.

```php
'line_items' => [
    [
        'name' => 'Producto 1',
        'code' => '1234567890',
        'quantity' => 1.0,
        'unit_code' => '94',
        'unit_price' => 8403.36,
        'total_amount' => 8403.36,
        'free_of_charge' => false,
        'item_type' => '010',
        'taxes' => [
            [
                'code' => '01',
                'percent' => 19.0,
                'tax_amount' => 1596.64,
                'taxable_amount' => 8403.36
            ]
        ],
        'allowance_charges' => ...
    ]
];
```

### Cargos o descuentos

Para aplicar cargos o descuentos a nivel de item.

```php
'allowance_charges' => [
    [
        'is_charge' => true, // true: cargo, false: descuento
        'reason_code' => '00', // Código del motivo del descuento o cargo (ver listado de códigos)
        'percentage' => 10.00, // Porcentaje de descuento o cargo
        'amount' => 840.34, // Monto del descuento o cargo
        'base_amount' => 8403.36, // Monto base del descuento o cargo
    ],
];
```

### Notas Crédito/Débito

Cuando emitimos notas crédito o débito la DIAN nos pide que enviemos el motivo por el cual se emite esta misma.

```php
'operation_type' => '2' // Anulación de factura electrónica
```

### Documento equivalente electrónico (tiquete P.O.S.)

El tipo `equivalent-document` usa la misma estructura de la factura, con su propia resolución de numeración, más estos datos obligatorios:

```php
'software_manufacturer' => [
    'name' => 'Nombre Apellido',
    'company' => 'FABRICANTE S.A.S.',
    'software' => 'Nombre del software'
],
'buyer_benefits' => [
    'code' => '222222222222', // Documento del comprador
    'name' => 'Consumidor final',
    'points' => 0
],
'point_of_sale' => [
    'plate' => 'CAJA-01', // Placa de inventario de la caja
    'location' => 'Tienda Centro',
    'cashier' => 'Nombre del cajero',
    'type' => 'Caja principal',
    'sale_code' => 'EPOS1',
    'subtotal' => 8403.36
]
```

### Notas de ajuste al documento equivalente

Los tipos `equivalent-credit-note` y `equivalent-debit-note` corrigen un documento equivalente. Usan la estructura de las notas, con `operation_type` igual a `20` y la referencia al documento con `document_type` igual a `20`:

```php
'operation_type' => '20',
'correction_reason' => '2', // Anulación del documento equivalente electrónico
'billing_reference' => [
    'document_type' => '20',
    'prefix' => 'EPOS',
    'number' => '1',
    'unique_identifier' => 'cude_documento',
    'issue_date' => '2024-01-17T10:30:00Z'
]
```

### Documento soporte en adquisiciones a no obligados a facturar

Tipo `support-document`, con `operation_type` `10` para un vendedor residente y `11` para uno que no lo es. Lleva su propia resolución de numeración. Cada línea puede llevar `purchase_date`, el día de la compra: si es el de la generación se informa como operación individual y, si es anterior, como acumulado semanal. Sin él se toma el día de la generación.

```php
'purchase_date' => '2024-01-17T10:30:00-05:00',
```

### Nota de ajuste al documento soporte

Tipo `support-adjustment-note`. Usa la misma `operation_type` del documento que corrige, con el motivo y la referencia:

```php
'correction_reason' => '2', // Anulación del documento soporte
'billing_reference' => [
    'document_type' => '05',
    'prefix' => 'DS',
    'number' => '1',
    'unique_identifier' => 'cuds_documento',
    'issue_date' => '2024-01-17T10:30:00Z'
]
```

### Instanciar `DocumentBuilder`

```php
use DazzaDev\DianXmlGenerator\Builder\DocumentBuilder;

$documentBuilder = new DocumentBuilder(
    type: 'invoice', // invoice, support-document, support-adjustment-note, credit-note, debit-note, equivalent-document, equivalent-credit-note o equivalent-debit-note
    documentData: $documentData,
    environment: '2', // 1: Producción, 2: Pruebas
    software: $software,
);
```

### Generar el XML

```php
$xml = $documentBuilder->getXml();
```

### Obtener el documento

```php
$document = $documentBuilder->getDocument();
```
