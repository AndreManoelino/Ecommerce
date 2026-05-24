<?php

if (! function_exists('cepValido')) {

    function cepValido(?string $cep): bool
    {
        $cep = preg_replace('/\D/', '', $cep ?? '');

        return strlen($cep) === 8;
    }
}

if (! function_exists('formatarCep')) {

    function formatarCep(?string $cep): string
    {
        $cep = preg_replace('/\D/', '', $cep ?? '');

        if (strlen($cep) !== 8) {
            return $cep;
        }

        return substr($cep, 0, 5) . '-' . substr($cep, 5, 3);
    }
}

if (! function_exists('cepSomenteNumeros')) {

    function cepSomenteNumeros(?string $cep): string
    {
        return preg_replace('/\D/', '', $cep ?? '');
    }
}

if (! function_exists('ufValida')) {

    function ufValida(?string $uf): bool
    {
        $ufs = [
            'AC','AL','AP','AM',
            'BA','CE','DF','ES',
            'GO','MA','MT','MS',
            'MG','PA','PB','PR',
            'PE','PI','RJ','RN',
            'RS','RO','RR','SC',
            'SP','SE','TO'
        ];

        return in_array(
            strtoupper(trim($uf ?? '')),
            $ufs
        );
    }
}

if (! function_exists('normalizarUf')) {

    function normalizarUf(?string $uf): string
    {
        return strtoupper(
            trim($uf ?? '')
        );
    }
}

if (! function_exists('enderecoCompleto')) {

    function enderecoCompleto(array $endereco): string
    {
        return trim(
            ($endereco['rua'] ?? '') . ', ' .
            ($endereco['numero'] ?? '') . ' - ' .
            ($endereco['bairro'] ?? '') . ', ' .
            ($endereco['cidade'] ?? '') . '/' .
            ($endereco['estado'] ?? '')
        );
    }
}