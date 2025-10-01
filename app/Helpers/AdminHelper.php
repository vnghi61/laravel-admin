<?php

namespace App\Helpers;

use Carbon\Carbon;
use Encore\Admin\Grid;

class AdminHelper
{
    public static function formatDate($date, $format = 'd-m-Y')
    {
        return $date ? Carbon::parse($date)->format($format) : '';
    }

    public static function formatDateTime($date, $format = 'd-m-Y H:i:s')
    {
        return $date ? Carbon::parse($date)->format($format) : '';
    }

    public static function formatCurrency($value)
    {
        return number_format($value, 0, ',', '.') . ' VND';
    }

    public static function getStatusLabel($status)
    {
        return $status ? 'Active' : 'Disable';
    }

    public static function getStatusOptions()
    {
        return [
            1 => 'Active',
            0 => 'Disable'
        ];
    }

    public static function getStatusColors()
    {
        return [
            0 => 'danger',
            1 => 'success'
        ];
    }

    public static function getStatusNewsColors()
    {
        return [
            'draft' => 'danger',
            'published' => 'success'
        ];
    }

    public static function getStatusPromotionColors()
    {
        return [
            'inactive' => 'danger',
            'active' => 'success'
        ];
    }

    public static function getPaymentStatusLabel()
    {
        return [
            'paid' => 'success',
            'unpaid' => 'danger'
        ];
    }

    public static function addQuickSearch($grid)
    {
        $columns = self::getGridColumns($grid);

        // Loại bỏ các cột quan hệ (chứa dấu '.')
        $columns = array_filter($columns, function ($column) {
            return strpos($column, '.') === false;
        }, ARRAY_FILTER_USE_KEY);

        $grid->quickSearch(function ($model, $query) use ($columns) {
            foreach ($columns as $column => $label) {
                $model->orWhere(function ($model) use ($column, $query) {
                    $values = array_map('trim', explode(',', $query));
                    foreach ($values as $value) {
                        if (empty($value)) continue;
                        $model->orWhere($column, 'like', "%{$value}%");
                    }
                });
            }
        });

        return $grid;
    }

    public static function getGridColumns($grid)
    {
        $columns = [];
        foreach ($grid->getColumns() as $column) {
            $columns[$column->getName()] = $column->getLabel();
        }

        return $columns;
    }

    public static function getColumnLabels(Grid $grid)
    {
        $labels = [];

        foreach ($grid->columns() as $column) {
            $labels[$column->getName()] = $column->getLabel();
        }

        return $labels;
    }

    public static function getPublicPromotionColors($value){
        return $value ? 'success' : 'danger';
    }
}
