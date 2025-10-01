<?php

namespace App\Admin\Controllers;

use App\Admin\Extensions\Exporters\GridExcelExporter;
use App\Helpers\AdminHelper;
use App\Models\Service;
use App\Models\ServiceCategory;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class ServiceController extends AdminController
{
    protected $title = 'Service Management';

    protected function grid()
    {
        $grid = new Grid(new Service());

        $grid->disableFilter();

        $grid->column('image', __('Image'))->image('',30,30);
        $grid->column('name', __('Name'))->filter()->sortable();
        $grid->column('category.name', __('Category'));
        $grid->column('price', __('Price'))->filter()->sortable();
        $grid->column('active', __('Status'))->using(AdminHelper::getStatusOptions())
            ->label(AdminHelper::getStatusColors())->filter();
        $grid->column('created_at', __('Created at'))->display(function ($value) {
            return AdminHelper::formatDate($value);
        })->filter()->sortable();

        AdminHelper::addQuickSearch($grid);

        $heading = AdminHelper::getColumnLabels($grid);

        $name = 'services_' . date('Ymd_His') . '.xlsx';

        $grid->exporter((new GridExcelExporter($grid, $heading, $name)));

        return $grid;
    }

    protected function detail($id)
    {
        $show = new Show(Service::findOrFail($id));

        $show->field('image', __('Image'))->image('',100,100);
        $show->field('name', __('Name'));
        $show->field('slug', __('Slug'));
        $show->field('category.name', __('Category'));
        $show->field('description', __('description'));
        $show->field('price', __('Price'));
        $show->field('active', __('Display'))->using(AdminHelper::getStatusOptions());
        $show->field('created_at', __('Created at'))->display(function ($value) {
            return AdminHelper::formatDate($value);
        });

        return $show;
    }

    protected function form()
    {
        $form = new Form(new Service());

        $form->text('name', __('Name'))->required();
        $form->text('slug', __('Slug'))->required()->rules(
            'unique:services,slug,{{id}}',
            ['unique' => 'Slug đã tồn tại']
        );
        $form->select('category_id', __('Category'))->options(ServiceCategory::pluck('name', 'id'))->required();
        $form->image('image', __('Image'));
        $form->textarea('description', __('Description'));
        $form->decimal('price', __('Price'))->required()->default(0);
        $form->radio('active', __('Display'))->options(AdminHelper::getStatusOptions());

        return $form;
    }
}