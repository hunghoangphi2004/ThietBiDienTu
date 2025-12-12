<?php

namespace App\Helpers;

class PaginationHelper
{
    public static function handle($objectPagination, $query, $countProducts)
    {
        if (isset($query['page'])) {
            $objectPagination['currentPage'] = (int)$query['page'];
        }

        $objectPagination['skip'] = ($objectPagination['currentPage'] - 1) * $objectPagination['limitItems'];

        $totalPage = ceil($countProducts / $objectPagination['limitItems']);
        $objectPagination['totalPage'] = $totalPage;

        return $objectPagination;
    }
}
