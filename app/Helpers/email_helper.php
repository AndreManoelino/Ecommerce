<?php

if (! function_exists('emailValido')) {

    function emailValido(?string $email): bool
    {
        if (empty($email)) {
            return false;
        }

        return filter_var(
            trim($email),
            FILTER_VALIDATE_EMAIL
        ) !== false;
    }
}

if (! function_exists('normalizarEmail')) {

    function normalizarEmail(?string $email): string
    {
        return strtolower(
            trim($email ?? '')
        );
    }
}

if (! function_exists('dominioEmail')) {

    function dominioEmail(?string $email): ?string
    {
        if (! emailValido($email)) {
            return null;
        }

        return substr(
            strrchr($email, '@'),
            1
        );
    }
}

if (! function_exists('emailCorporativo')) {

    function emailCorporativo(?string $email): bool
    {
        if (! emailValido($email)) {
            return false;
        }

        $dominiosGratuitos = [
            'gmail.com',
            'hotmail.com',
            'outlook.com',
            'yahoo.com',
            'bol.com.br',
            'uol.com.br'
        ];

        return ! in_array(
            dominioEmail($email),
            $dominiosGratuitos
        );
    }
}