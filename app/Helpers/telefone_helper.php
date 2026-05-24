<?php

if (! function_exists('telefoneValido')) {

    function telefoneValido(?string $telefone): bool
    {
        $telefone = somenteNumeros($telefone);

        return strlen($telefone) >= 10
            && strlen($telefone) <= 11;
    }
}

if (! function_exists('somenteTelefone')) {

    function somenteTelefone(?string $telefone): string
    {
        return somenteNumeros($telefone);
    }
}

if (! function_exists('telefoneWhatsapp')) {

    function telefoneWhatsapp(?string $telefone): bool
    {
        $telefone = somenteNumeros($telefone);

        return strlen($telefone) === 11;
    }
}

if (! function_exists('codigoArea')) {

    function codigoArea(?string $telefone): ?string
    {
        $telefone = somenteNumeros($telefone);

        if (strlen($telefone) < 10) {
            return null;
        }

        return substr($telefone, 0, 2);
    }
}

if (! function_exists('formatarTelefone')) {

    function formatarTelefone(?string $telefone): string
    {
        $telefone = somenteNumeros($telefone);

        if (strlen($telefone) === 11) {

            return preg_replace(
                '/(\d{2})(\d{5})(\d{4})/',
                '($1) $2-$3',
                $telefone
            );
        }

        if (strlen($telefone) === 10) {

            return preg_replace(
                '/(\d{2})(\d{4})(\d{4})/',
                '($1) $2-$3',
                $telefone
            );
        }

        return $telefone;
    }
}

if (! function_exists('telefoneMascarado')) {

    function telefoneMascarado(?string $telefone): string
    {
        $telefone = somenteNumeros($telefone);

        if (strlen($telefone) === 11) {

            return preg_replace(
                '/(\d{2})(\d{3})(\d{4})(\d{2})/',
                '($1) $2****-$4',
                $telefone
            );
        }

        return $telefone;
    }
}