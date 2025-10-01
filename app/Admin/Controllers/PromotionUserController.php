<?php

namespace App\Admin\Controllers;

use App\Admin\Extensions\Exporters\GridExcelExporter;
use App\Helpers\AdminHelper;
use App\Models\Promotion;
use App\Models\PromotionUser;
use App\Models\User;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use Encore\Admin\Form;

class PromotionUserController extends AdminController
{
    protected $title = 'Promotion User Management';

    protected function grid()
    {
        $grid = new Grid(new User());

        $grid->disableFilter();
        $grid->disableBatchActions();
        $grid->actions(function ($actions) {
            $actions->disableEdit();
            $actions->disableDelete();
        });
        $grid->disableFilter();
        $grid->disableRowSelector();

        $grid->model()->withCount([
            'promotions as promotions_available_count' => function ($query) {
                $query->where('promotion_users.quantity', '>', 0);
            }
        ]);

        $grid->column('name', __('User Name'))->filter()->sortable();
        $grid->column('phone', __('User Phone'))->filter()->sortable();
        $grid->column('email', __('User Email'))->filter()->sortable();
        $grid->column('promotions_available_count', 'Số lượng Promotion khả dụng');
        $grid->column('created_at', __('Date'))->display(function ($value) {
            return AdminHelper::formatDateTime($value);
        })->filter()->sortable();

        AdminHelper::addQuickSearch($grid);

        $heading = AdminHelper::getColumnLabels($grid);

        $name = 'users_promotions_' . date('Ymd_His') . '.xlsx';

        $grid->exporter((new GridExcelExporter($grid, $heading, $name)));

        return $grid;
    }

    protected function detail($id)
    {
        $show = new Show(User::findOrFail($id));

        $show->field('name', 'Tên');
        $show->field('email', 'Email');
        $show->field('phone', 'SĐT');

        $show->promotions('Danh sách Promotion', function ($promotion) {
            $promotion->disableBatchActions();
            $promotion->disableActions();
            $promotion->disableCreateButton();
            $promotion->disableExport();
            $promotion->disableFilter();
            $promotion->disableRowSelector();
            $promotion->disablePerPageSelector();
            $promotion->disableTools();
            $promotion->disablePagination();

            $promotion->resource('/admin/promotions');
            $promotion->column('name', 'Tên Promotion');
            $promotion->column('code', 'Code Promotion');

            // Hiển thị trực tiếp từ pivot
            $promotion->column('quantity', 'Số lượng')->display(function () {
                return $this->pivot->quantity ?? 'N/A';
            });
        });

        return $show;
    }
    protected function form()
    {
        $form = new Form(new PromotionUser());

        $form->select('user_id', __('User'))
            ->options(User::pluck('name', 'id'))
            ->required();

        $form->select('promotion_id', __('Promotion'))
            ->options(Promotion::where('is_public', 0)->pluck('name', 'id'))
            ->required();

        $form->number('quantity', __('Quantity'))
            ->required()
            ->min(1)
            ->default(1);

        // Hook xử lý lưu
        $form->saving(function (Form $form) {
            $exists = PromotionUser::where('user_id', $form->user_id)
                ->where('promotion_id', $form->promotion_id)
                ->first();

            if ($exists) {
                $exists->quantity += $form->quantity;
                $exists->save();

                admin_toastr('Thêm thành công', 'success');
                return redirect(admin_url('promotion-user'));
            }
        });

        return $form;
    }
}
