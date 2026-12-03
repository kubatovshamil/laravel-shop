<?php

return [
    'required' => 'Поле «:attribute» обязательно.',
    'email' => 'Поле «:attribute» должно быть корректным email-адресом.',
    'unique' => 'Такое значение поля «:attribute» уже существует.',
    'confirmed' => 'Поле «:attribute» не совпадает с подтверждением.',
    'integer' => 'Поле «:attribute» должно быть целым числом.',
    'numeric' => 'Поле «:attribute» должно быть числом.',
    'boolean' => 'Поле «:attribute» должно быть логическим значением.',
    'url' => 'Поле «:attribute» должно быть корректной ссылкой.',
    'alpha_dash' => 'Поле «:attribute» может содержать только буквы, цифры, дефис и подчёркивание.',
    'exists' => 'Выбранное значение поля «:attribute» не найдено.',
    'enum' => 'Выбрано некорректное значение поля «:attribute».',

    'min' => [
        'numeric' => 'Поле «:attribute» должно быть не меньше :min.',
        'string' => 'Поле «:attribute» должно содержать минимум :min символов.',
        'array' => 'Поле «:attribute» должно содержать минимум :min элементов.',
    ],

    'max' => [
        'numeric' => 'Поле «:attribute» должно быть не больше :max.',
        'string' => 'Поле «:attribute» должно содержать не больше :max символов.',
        'array' => 'Поле «:attribute» должно содержать не больше :max элементов.',
    ],

    'attributes' => [
        'name' => 'имя',
        'title' => 'название',
        'email' => 'email',
        'password' => 'пароль',
        'slug' => 'slug',
        'description' => 'описание',
        'price' => 'цена',
        'stock' => 'остаток',
        'category_id' => 'категория',
        'image_url' => 'ссылка на изображение',
        'quantity' => 'количество',
        'customer_name' => 'имя',
        'customer_email' => 'email',
        'shipping_address' => 'адрес доставки',
    ],
];
