<?php

if (! function_exists('removerAcentos')) {

    function removerAcentos(?string $texto): string
    {
        $texto = $texto ?? '';

        return iconv(
            'UTF-8',
            'ASCII//TRANSLIT',
            $texto
        );
    }
}

if (! function_exists('gerarSlug')) {

    function gerarSlug(?string $texto): string
    {
        $texto = removerAcentos($texto);

        $texto = strtolower($texto);

        $texto = preg_replace(
            '/[^a-z0-9]+/',
            '-',
            $texto
        );

        return trim($texto, '-');
    }
}

if (! function_exists('limitarTexto')) {

    function limitarTexto(
        ?string $texto,
        int $limite = 100
    ): string
    {
        $texto = trim($texto ?? '');

        if (strlen($texto) <= $limite) {
            return $texto;
        }

        return substr(
            $texto,
            0,
            $limite
        ) . '...';
    }
}

if (! function_exists('gerarCodigoAleatorio')) {

    function gerarCodigoAleatorio(
        int $tamanho = 10
    ): string
    {
        $caracteres =
            'ABCDEFGHIJKLMNOPQRSTUVWXYZ' .
            'abcdefghijklmnopqrstuvwxyz' .
            '0123456789';

        $codigo = '';

        for ($i = 0; $i < $tamanho; $i++) {

            $codigo .= $caracteres[
                random_int(
                    0,
                    strlen($caracteres) - 1
                )
            ];
        }

        return $codigo;
    }
}

if (! function_exists('gerarProtocolo')) {

    function gerarProtocolo(): string
    {
        return date('YmdHis')
            . random_int(1000, 9999);
    }
}

if (! function_exists('nomeAbreviado')) {

    function nomeAbreviado(?string $nome): string
    {
        $partes = explode(
            ' ',
            trim($nome ?? '')
        );

        if (count($partes) <= 1) {
            return $nome ?? '';
        }

        return $partes[0] . ' ' . end($partes);
    }
}

if (! function_exists('mascararEmail')) {

    function mascararEmail(?string $email): string
    {
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return '';
        }

        [$usuario, $dominio] = explode('@', $email);

        return substr($usuario, 0, 2)
            . '*****@'
            . $dominio;
    }
}