<?php

namespace App\Admin\Controllers;

use App\Admin\Extensions\Exporters\GridExcelExporter;
use App\Helpers\AdminHelper;
use App\Models\NewsCategory;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class NewsCategoryController extends AdminController
{
    protected $title = 'News Category Management';

    protected function grid()
    {
        $grid = new Grid(new NewsCategory());

        $grid->disableFilter();

        $grid->column('name', __('Name'))->filter()->sortable();
        $grid->column('created_at', __('Created at'))->display(function ($value) {
            return AdminHelper::formatDateTime($value);
        })->filter()->sortable();

        $grid = AdminHelper::addQuickSearch($grid);

        $heading = AdminHelper::getColumnLabels($grid);

        $name = 'news_category_'.date('Ymd_His').'.xlsx';

        $grid->exporter((new GridExcelExporter($grid, $heading, $name)));

        return $grid;
    }

    protected function detail($id)
    {
        $show = new Show(NewsCategory::findOrFail($id));

        $show->field('name', __('Name'));
        $show->field('slug', __('Slug'));
        $show->field('created_at', __('Date'))->display(function ($value) {
            return AdminHelper::formatDateTime($value);
        });
        return $show;
    }

    protected function form()
    {
        $form = new Form(new NewsCategory());

        $form->text('name', __('Name'))->required();
        $form->text('slug', __('Slug'))
             ->required()
             ->rules('unique:news,slug,{{id}}',['unique'=> 'Slug đã tồn tại']);

        return $form;
    }
}