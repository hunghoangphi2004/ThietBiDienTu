<?php

namespace App\Helpers;

class SearchHelper
{
    public static function handle($query)
    {
        $objectSearch = [
            'keyword' => '',
            'regex'   => null,   
        ];

        if (isset($query['keyword']) && $query['keyword'] !== '') {
            $objectSearch['keyword'] = $query['keyword'];
            $objectSearch['regex'] = $query['keyword']; 
        }

        return $objectSearch;
    }
}
