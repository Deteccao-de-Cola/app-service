<?php

namespace App\Http\Controllers\Shared;

class Helper
{
    public static function convertStringToArrayNumber($string = "")
    {
        $arr = explode(",", $string);

        $filtered = [];
        foreach ($arr as $item) {
            if (is_numeric($item)) {
                $filtered[] = (int)$item;
            }
        }
        return $filtered;
    }

    public static function validaCPF($cpf)
    {

        // Extrai somente os números
        $cpf = preg_replace('/[^0-9]/is', '', $cpf);
        // Verifica se foi informado todos os digitos corretamente
        if (strlen($cpf) != 11) {
            return false;
        }

        // Verifica se foi informada uma sequência de digitos repetidos. Ex: 111.111.111-11
        if (preg_match('/(\d)\1{10}/', $cpf)) {
            return false;
        }

        // Faz o calculo para validar o CPF
        for ($t = 9; $t < 11; $t++) {
            for ($d = 0, $c = 0; $c < $t; $c++) {
                $d += (int)$cpf[$c] * (($t + 1) - $c);
            }
            $d = ((10 * $d) % 11) % 10;
            if ($cpf[$c] != $d) {
                return false;
            }
        }
        return true;

    }

    public static function convertQueryBuilderPaginationToEloquent($data)
    {
        $converted_data = [];
        var_dump($converted_data, $data);
        // $converted_data['data'] = $data;
        return;
        $converted_data['links'] = [];
        $converted_data['links']['first']    = $data->first_page_url;
        $converted_data['links']['last']     = $data['last_page_url'];
        $converted_data['links']['prev']     = $data['prev_page_url'];
        $converted_data['links']['next']     = $data['next_page_url'];

        $converted_data['meta'] = [];
        $converted_data['meta']['current_page']     = $data['current_page'];
        $converted_data['meta']['from']             = $data['from'];
        $converted_data['meta']['last_page']        = $data['last_page'];
        $converted_data['meta']['links']            = $data['links'];

        return $converted_data;
    }

}
