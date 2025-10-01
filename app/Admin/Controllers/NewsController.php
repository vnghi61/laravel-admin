<?php

namespace App\Admin\Controllers;

use App\Admin\Extensions\Exporters\GridExcelExporter;
use App\Helpers\AdminHelper;
use App\Models\News;
use Encore\Admin\Controllers\AdminController;
use App\Models\NewsCategory;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class NewsController extends AdminController
{
    protected $title = 'News Management';

    protected function grid()
    {
        $grid = new Grid(new News());

        $grid->disableFilter();

        $grid->column('image', __('Image'))->image('',30,30);
        $grid->column('title', __('Title'))->filter()->sortable();
        $grid->column('category.name', __('Category'));
        $grid->column('view', __('View'))->sortable();
        $grid->column('status', __('Status'))->label(AdminHelper::getStatusNewsColors())->filter();
        $grid->column('created_at', __('Created at'))->display(function ($value) {
            return AdminHelper::formatDateTime($value);
        })->filter()->sortable();

        AdminHelper::addQuickSearch($grid);

        $heading = AdminHelper::getColumnLabels($grid);

        $name = 'news_'.date('Ymd_His').'.xlsx';

        $grid->exporter((new GridExcelExporter($grid, $heading, $name)));

        return $grid;
    }

    protected function detail($id)
    {
        $show = new Show(News::findOrFail($id));

        $show->field('image', __('Image'))->image('',100,100);
        $show->field('title', __('Title'));
        $show->field('slug', __('Slug'));
        $show->field('category.name', __('Category'));
        $show->field('content', __('Content'));
        $show->field('view', __('View'));
        $show->field('status', __('Status'))->using(AdminHelper::getStatusNewsColors());
        $show->field('created_at', __('Created at'))->display(function ($value) {
            return AdminHelper::formatDateTime($value);
        });
        return $show;
    }

    protected function form()
    {
        $form = new Form(new News());

        $form->hidden('user_id')->default(auth()->id());
        $form->image('image', __('Image'));
        $form->select('category_id', __('Category'))->options(NewsCategory::pluck('name', 'id'))->required();
        $form->text('title', __('Title'))->required();
        $form->text('slug', __('Slug'))->required()->rules('unique:news,slug,{{id}}',['unique'=> 'Slug đã tồn tại']);
        $form->textarea('content', __('Content'));
        $form->radio('status', __('Status')) ->options([
            'draft'     => 'Draft',
            'published' => 'Published',
        ])->required()->default('published');

        return $form;
    }
}