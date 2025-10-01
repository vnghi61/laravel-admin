<?php

namespace App\Admin\Controllers;

use App\Admin\Extensions\Exporters\GridExcelExporter;
use App\Helpers\AdminHelper;
use App\Models\Invoice;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class InvoiceController extends AdminController
{
    protected $title = 'Invoice Management';

    protected function grid()
    {
        $grid = new Grid(new Invoice());
        $grid->disableCreateButton();
        $grid->disableBatchActions();
        $grid->disableFilter();


        $grid->actions(function ($actions) {
            $actions->disableEdit();
            $actions->disableDelete();
        });

        $grid->column('invoice_number', __('Invoice Number'));
        $grid->column('booking.invoice_number', __('Booking'));
        $grid->column('customer', __('Customer'))->display(function () {
            if ($this->user) {
                return $this->user->name;
            }
        
            return $this->booking ? $this->booking->customer_name : '-';
        });
        $grid->column('total_amount', __('Total Amount'))->display(function ($value) {
            return AdminHelper::formatCurrency($value);
        });
        $grid->column('payment_method', __('Payment Method'));
        $grid->column('created_at', __('Date'))->display(function ($value) {
            return AdminHelper::formatDateTime($value);
        });

        AdminHelper::addQuickSearch($grid);

        $heading = AdminHelper::getColumnLabels($grid);

        $name = 'invoices_' . date('Ymd_His') . '.xlsx';

        $grid->exporter((new GridExcelExporter($grid, $heading, $name)));

        return $grid;
    }

    protected function detail($id)
    {
        $show = new Show(Invoice::findOrFail($id));

        $show->panel()
        ->tools(function ($tools) {
            $tools->disableEdit();
            $tools->disableDelete();
        });
        $show->field('invoice_number', __('Invoice Number'));
        $show->field('booking.invoice_number', __('Booking'));
        $show->field('customer', __('Customer'))->display(function () {
            if ($this->user) {
                return $this->user->name;
            }
        
            return $this->booking ? $this->booking->customer_name : '-';
        });

        $show->field('total_amount', __('Total Amount'))->display(function ($value) {
            return AdminHelper::formatCurrency($value);
        });
        $show->field('payment_method', __('Payment Method'));
        $show->field('created_at', __('Date'))->display(function ($value) {
            return AdminHelper::formatDateTime($value);
        });


        return $show;
    }
}