<?php

return [
    'required' => 'Il campo :attribute è obbligatorio.',
    'string' => 'Il campo :attribute deve essere un testo.',
    'integer' => 'Il campo :attribute deve essere un numero intero.',
    'numeric' => 'Il campo :attribute deve essere un numero.',
    'boolean' => 'Il campo :attribute deve essere vero o falso.',
    'array' => 'Il campo :attribute non è valido.',
    'email' => 'Inserisci un indirizzo email valido.',
    'date' => 'Il campo :attribute non è una data valida.',
    'date_format' => 'Il campo :attribute non ha un formato valido (:format).',
    'after' => 'Il campo :attribute deve essere successivo a :date.',
    'after_or_equal' => 'Il campo :attribute non può essere precedente a :date.',
    'exists' => 'Il valore scelto per :attribute non è valido.',
    'unique' => 'Il valore di :attribute è già in uso.',
    'confirmed' => 'La conferma di :attribute non corrisponde.',

    'between' => [
        'numeric' => 'Il campo :attribute deve essere compreso tra :min e :max.',
        'string' => 'Il campo :attribute deve avere tra :min e :max caratteri.',
    ],
    'min' => [
        'numeric' => 'Il campo :attribute deve essere almeno :min.',
        'string' => 'Il campo :attribute deve avere almeno :min caratteri.',
    ],
    'max' => [
        'numeric' => 'Il campo :attribute non può superare :max.',
        'string' => 'Il campo :attribute non può superare :max caratteri.',
    ],

    'password' => [
        'letters' => 'La password deve contenere almeno una lettera.',
        'mixed' => 'La password deve contenere una maiuscola e una minuscola.',
        'numbers' => 'La password deve contenere almeno un numero.',
        'symbols' => 'La password deve contenere almeno un simbolo.',
        'uncompromised' => 'Questa password è apparsa in una fuga di dati: scegline un\'altra.',
    ],

    'attributes' => [
        'name' => 'nome',
        'email' => 'email',
        'password' => 'password',
        'duration' => 'durata',
        'price' => 'prezzo',
        'active' => 'attivo',
        'services' => 'servizi',
        'weekday' => 'giorno',
        'start_time' => 'ora di inizio',
        'end_time' => 'ora di fine',
        'start_date' => 'data di inizio',
        'end_date' => 'data di fine',
        'reason' => 'motivo',
        'date' => 'data',
        'service_id' => 'servizio',
        'operator_id' => 'operatore',
        'starts_at' => 'orario',
    ],
];