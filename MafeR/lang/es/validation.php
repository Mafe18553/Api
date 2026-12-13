<?php

// Sin este archivo, con APP_LOCALE=es Laravel mostraba claves como "validation.required".
return [
    'array' => 'El campo :attribute debe ser un arreglo.',
    'boolean' => 'El campo :attribute debe ser verdadero o falso.',
    'distinct' => 'El campo :attribute tiene un valor repetido.',
    'email' => 'El campo :attribute debe ser un correo electrónico válido.',
    'exists' => 'El valor seleccionado en :attribute no existe.',
    'in' => 'El valor seleccionado en :attribute no es válido.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'max' => [
        'array' => 'El campo :attribute no debe tener más de :max elementos.',
        'numeric' => 'El campo :attribute no debe ser mayor que :max.',
        'string' => 'El campo :attribute no debe superar los :max caracteres.',
    ],
    'min' => [
        'array' => 'El campo :attribute debe tener al menos :min elementos.',
        'numeric' => 'El campo :attribute debe ser al menos :min.',
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
    ],
    'numeric' => 'El campo :attribute debe ser un número.',
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser texto.',
    'unique' => 'El valor de :attribute ya está registrado.',

    'attributes' => [
        'nombre' => 'nombre',
        'sku' => 'SKU',
        'descripcion' => 'descripción',
        'precio_cop' => 'precio (COP)',
        'stock' => 'stock',
        'activo' => 'activo',
        'nit_o_cedula' => 'NIT o cédula',
        'telefono' => 'teléfono',
        'departamento' => 'departamento',
        'ciudad' => 'ciudad',
        'direccion' => 'dirección',
        'cliente_id' => 'cliente',
        'items' => 'productos del pedido',
        'items.*.producto_id' => 'producto',
        'items.*.cantidad' => 'cantidad',
        'estado' => 'estado',
        'email' => 'correo electrónico',
        'password' => 'contraseña',
    ],
];
