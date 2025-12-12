<?php

namespace App\Helpers;

class FilterHelper
{
    /**
     * Trả về danh sách trạng thái sản phẩm với class 'active' dựa trên query.
     *
     * @param array $query Mảng query, ví dụ ['status' => 'active']
     * @return array
     */
    public static function filterStatus(array $query = []): array
    {
        $filterStatus = [
            [
                'name' => 'Tất cả',
                'status' => '',
                'class' => '',
            ],
            [
                'name' => 'Hoạt động',
                'status' => 'active',
                'class' => '',
            ],
            [
                'name' => 'Dừng hoạt động',
                'status' => 'inactive',
                'class' => '',
            ],
        ];

        $status = $query['status'] ?? '';

        foreach ($filterStatus as &$item) {
            if ($item['status'] === $status) {
                $item['class'] = 'active';
                break;
            }
        }

        return $filterStatus;
    }

    public static function filterOrderStatus(array $query = []): array
    {
        $filterStatus = [
            [
                'name' => 'Tất cả',
                'status' => '',
                'class' => '',
            ],
            [
                'name' => 'Đã thanh toán',
                'status' => 'paid',
                'class' => '',
            ],
            [
                'name' => 'Chưa thanh toán',
                'status' => 'pending',
                'class' => '',
            ],
        ];

        $status = $query['status'] ?? '';

        foreach ($filterStatus as &$item) {
            if ($item['status'] === $status) {
                $item['class'] = 'active';
                break;
            }
        }

        return $filterStatus;
    }
    
}
