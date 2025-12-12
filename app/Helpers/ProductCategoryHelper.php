<?php

namespace App\Helpers;

use App\Models\ProductCategory;

class ProductCategoryHelper
{
    public static function getSubCategory($parentId)
    {
        $getCategory = function($parentId) use (&$getCategory) {
            $subs = ProductCategory::where('parent_id', $parentId)
                ->where('status', 'active')
                ->where('deleted', false)
                ->get();

            $allSub = $subs->toArray();

            foreach ($subs as $sub) {
                $childs = $getCategory($sub->id);
                $allSub = array_merge($allSub, $childs);
            }

            return $allSub;
        };

        $result = $getCategory($parentId);
        
        return collect($result);
    }
}