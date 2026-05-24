<?php

if (! function_exists('somenteNumeros')) {

    function somenteNumeros(?string $valor): string
    {
        return preg_replace('/\D/', '', $valor ?? '');
    }
}

if (! function_exists('cpfValido')) {

    function cpfValido(?string $cpf): bool
    {
        $cpf = somenteNumeros($cpf);

        if (strlen($cpf) !== 11) {
            return false;
        }

        if (preg_match('/(\d)\1{10}/', $cpf)) {
            return false;
        }

        for ($t = 9; $t < 11; $t++) {

            $soma = 0;

            for ($c = 0; $c < $t; $c++) {
                $soma += ((int) $cpf[$c]) * (($t + 1) - $c);
            }

            $digito = ((10 * $soma) % 11) % 10;

            if ((int) $cpf[$t] !== $digito) {
                return false;
            }
        }

        return true;
    }
}

if (! function_exists('cnpjValido')) {

    function cnpjValido(?string $cnpj): bool
    {
        $cnpj = somenteNumeros($cnpj);

        if (strlen($cnpj) !== 14) {
            return false;
        }

        if (preg_match('/(\d)\1{13}/', $cnpj)) {
            return false;
        }

        $peso1 = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
        $peso2 = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

        $soma = 0;

        for ($i = 0; $i < 12; $i++) {
            $soma += ((int) $cnpj[$i]) * $peso1[$i];
        }

        $resto = $soma % 11;

        $digito1 = $resto < 2 ? 0 : 11 - $resto;

        if ((int) $cnpj[12] !== $digito1) {
            return false;
        }

        $soma = 0;

        for ($i = 0; $i < 13; $i++) {
            $soma += ((int) $cnpj[$i]) * $peso2[$i];
        }

        $resto = $soma % 11;

        $digito2 = $resto < 2 ? 0 : 11 - $resto;

        return (int) $cnpj[13] === $digito2;
    }
}

if (! function_exists('tipoDocumento')) {

    function tipoDocumento(?string $documento): ?string
    {
        $documento = somenteNumeros($documento);

        if (strlen($documento) === 11) {
            return 'CPF';
        }

        if (strlen($documento) === 14) {
            return 'CNPJ';
        }

        return null;
    }
}

if (! function_exists('documentoValido')) {

    function documentoValido(?string $documento): bool
    {
        $tipo = tipoDocumento($documento);

        if ($tipo === 'CPF') {
            return cpfValido($documento);
        }

        if ($tipo === 'CNPJ') {
            return cnpjValido($documento);
        }

        return false;
    }
}

if (! function_exists('formatarCpf')) {

    function formatarCpf(?string $cpf): string
    {
        $cpf = somenteNumeros($cpf);

        if (strlen($cpf) !== 11) {
            return $cpf;
        }

        return preg_replace(
            '/(\d{3})(\d{3})(\d{3})(\d{2})/',
            '$1.$2.$3-$4',
            $cpf
        );
    }
}

if (! function_exists('formatarCnpj')) {

    function formatarCnpj(?string $cnpj): string
    {
        $cnpj = somenteNumeros($cnpj);

        if (strlen($cnpj) !== 14) {
            return $cnpj;
        }

        return preg_replace(
            '/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/',
            '$1.$2.$3/$4-$5',
            $cnpj
        );
    }
}

if (! function_exists('formatarDocumento')) {

    function formatarDocumento(?string $documento): string
    {
        $tipo = tipoDocumento($documento);

        if ($tipo === 'CPF') {
            return formatarCpf($documento);
        }

        if ($tipo === 'CNPJ') {
            return formatarCnpj($documento);
        }

        return $documento ?? '';
    }
}