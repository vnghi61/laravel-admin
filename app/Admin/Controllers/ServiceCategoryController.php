<?php

namespace App\Admin\Controllers;

use App\Admin\Extensions\Exporters\GridExcelExporter;
use App\Helpers\AdminHelper;
use App\Models\ServiceCategory;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class ServiceCategoryController extends AdminController
{
    protected $title = 'Service Category Management';

    protected function grid()
    {
        $grid = new Grid(new ServiceCategory());

        $grid->disableFilter();

        $grid->column('image', __('Image'))->image('',30,30);
        $grid->column('name', __('Name'))->filter()->sortable();
        $grid->column('created_at', __('Created at'))->display(function ($value) {
            return AdminHelper::formatDateTime($value);
        })->filter()->sortable();

        AdminHelper::addQuickSearch($grid);

        $heading = AdminHelper::getColumnLabels($grid);

        $name = 'service_category_' . date('Ymd_His') . '.xlsx';

        $grid->exporter((new GridExcelExporter($grid, $heading, $name)));

        return $grid;
    }

    protected function detail($id)
    {
        $show = new Show(ServiceCategory::findOrFail($id));
        
        $show->field('image', __('Image'))->image('',100,100);
        $show->field('name', __('Name'));
        $show->field('slug', __('Slug'));
        $show->field('created_at', __('Date'))->display(function ($value) {
            return AdminHelper::formatDateTime($value);
        });
        return $show;
    }

    protected function form()
    {
        $form = new Form(new ServiceCategory());

        $form->image('image', __('Image'))->required();
        $form->text('name', __('Name'))->required();
        $form->text('slug', __('Slug'))->required()->rules(
            'unique:service_categories,slug,{{id}}',
            ['unique' => 'Slug đã tồn tại']
        );

        return $form;
    }
}