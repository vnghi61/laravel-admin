<?php

namespace App\Admin\Controllers;

use App\Admin\Extensions\Exporters\GridExcelExporter;
use App\Helpers\AdminHelper;
use App\Models\Promotion;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use Encore\Admin\Form;
use Illuminate\Validation\Rule;

class PromotionController extends AdminController
{
    protected $title = 'Promotion Management';

    protected function grid()
    {
        $grid = new Grid(new Promotion());

        $grid->disableFilter();

        $grid->column('image', __('Image'));
        $grid->column('name', __('Promotion Name'))->filter()->sortable();
        $grid->column('code', __('Promotion Code'))->filter()->sortable();
        $grid->column('type', __('Promotion Type'))->filter();
        $grid->column('value', __('Promotion Value'))->filter()->sortable();
        $grid->column('is_public', __('Public'))->using(AdminHelper::getStatusOptions())
        ->label(AdminHelper::getStatusColors())->filter();
        $grid->column('status', __('Status'))->label(AdminHelper::getStatusPromotionColors())->filter();
        $grid->column('start_date', __('Start Date'))->display(function ($value) {
            return AdminHelper::formatDateTime($value);
        })->filter()->sortable();
        $grid->column('start_date', __('End Date'))->display(function ($value) {
            return AdminHelper::formatDateTime($value);
        })->filter()->sortable();
        $grid->column('created_at', __('Date'))->display(function ($value) {
            return AdminHelper::formatDateTime($value);
        })->filter()->sortable();

        AdminHelper::addQuickSearch($grid);

        $heading = AdminHelper::getColumnLabels($grid);

        $name = 'promotions' . date('Ymd_His') . '.xlsx';

        $grid->exporter((new GridExcelExporter($grid, $heading, $name)));

        return $grid;
    }

    protected function detail($id)
    {
        $show = new Show(Promotion::findOrFail($id));

        $show->field('image', __('Image'));
        $show->field('name', __('Promotion Name'));
        $show->field('code', __('Promotion Code'));
        $show->field('type', __('Promotion Type'));
        $show->field('value', __('Promotion Value'));
        $show->field('status', __('Status'));
        $show->field('minimum_order', __('Minimum Order'));
        $show->field('max_amount', __('Max Amount'));
        $show->field('total_quantity', __('Total Quantity'));
        $show->field('total_quantity_per_user', __('Total Quantity Per User'));
        $show->field('is_public', __('Public'))->using(AdminHelper::getStatusOptions());
        $show->field('description', __('Description'));
        $show->field('start_date', __('Start Date'))->display(function ($value) {
            return AdminHelper::formatDateTime($value);
        });
        $show->field('start_date', __('End Date'))->display(function ($value) {
            return AdminHelper::formatDateTime($value);
        });
        $show->field('created_at', __('Date'))->display(function ($value) {
            return AdminHelper::formatDateTime($value);
        });

        return $show;
    }

    protected function form()
    {
        $form = new Form(new Promotion());

        $form->image('image', __('Image'));
        $form->text('name', __('Promotion Name'))
            ->required()
            ->rules('unique:promotions,name,{{id}}', ['unique' => 'Tên đã tồn tại']);

        $form->text('code', __('Promotion Code'))
            ->required()
            ->rules(
                'unique:promotions,code,{{id}}',
                ['unique' => 'Mã khuyến mãi đã tồn tại']
            );

        $form->textarea('description', __('Description'));

        $form->radio('status', __('Status'))
            ->options(['inactive' => 'Inactive', 'active' => 'Active'])
            ->default('active');

        $form->radio('type', __('Type'))
            ->options([
                'percentage' => 'Percentage',
                'fixed'     => 'Fixed',
            ])
            ->when('percentage', function (Form $form) {
                $form->number('max_amount', __('Max Discount Amount'))
                ->rules('nullable|integer|min:0');
            })
            ->default('percentage');

        $form->number('value', __('Discount Value'))
        ->rules(function () {
            return [
                'required',
                Rule::when(
                    request()->input('type') === 'percentage',
                    ['integer', 'min:1', 'max:100']
                ),
                Rule::when(
                    request()->input('type') === 'amount',
                    ['integer', 'min:1']
                ),
            ];
        }, [
            'min' => 'Giá trị nhỏ nhất là :min',
            'max' => 'Giá trị lớn nhất là :max',
            'required' => 'Vui lòng nhập giá trị giảm',
            'integer' => 'Giá trị phải là số nguyên',
        ]);

        $form->number('minimum_order', __('Minimum Order'))->default(0);

        $form->number('total_quantity', __('Total Quantity'))->default(100);
        $form->number('total_quantity_per_user', __('Total Quantity Per User'))->default(1);

        $form->datetime('start_date', __('Start Date'))->default(now());
        $form->datetime('end_date', __('End Date'))
            ->rules('after:start_date', [
                'after' => 'Ngày kết thúc phải sau ngày bắt đầu',
            ]);

        $form->radio('is_public', __('Public'))->options(AdminHelper::getStatusOptions());

        return $form;
    }
}
