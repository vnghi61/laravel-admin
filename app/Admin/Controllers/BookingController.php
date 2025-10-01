<?php

namespace App\Admin\Controllers;

use App\Admin\Extensions\Exporters\GridExcelExporter;
use App\Admin\Tools\ConfirmBooking;
use App\Admin\Tools\CancelBooking;
use App\Admin\Tools\AddPaymentBooking;
use App\Helpers\AdminHelper;
use App\Models\Booking;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class BookingController extends AdminController
{
    protected $title = 'Booking Management';

    protected function grid()
    {
        $grid = new Grid(new Booking());

        $grid->disableCreateButton();
        $grid->disableBatchActions();
        $grid->disableFilter();

        $grid->column('invoice_number', __('Invoice Number'));
        $grid->column('customer_name', __('Customer Name'));
        $grid->column('customer_email', __('Email'));
        $grid->column('customer_phone', __('Phone'));
        $grid->column('booking_date', __('Date'))->display(function ($value) {
            return AdminHelper::formatDate($value);
        });
        $grid->column('booking_time', __('Time'));
        $grid->column('payment_status', __('Payment Status'))->label(AdminHelper::getPaymentStatusLabel());
        $grid->column('status', __('Status'))->label([
            'pending' => 'warning',
            'confirmed' => 'success',
            'cancelled' => 'danger'
        ]);

        $grid->actions(function ($actions) {
            $actions->disableEdit();
            $actions->disableDelete();

            if ($actions->row->status === 'pending' && $actions->row->status !== 'cancelled') {
                $actions->add(new ConfirmBooking());
            }

            if ($actions->row->status !== 'cancelled' && $actions->row->status !== 'confirmed') {
                $actions->add(new CancelBooking());
            }

            if ($actions->row->payment_status !== 'paid' && $actions->row->status !== 'cancelled') {
                $actions->add(new AddPaymentBooking());
            }
        });


        AdminHelper::addQuickSearch($grid);

        $heading = AdminHelper::getColumnLabels($grid);

        $name = 'bookings_' . date('Ymd_His') . '.xlsx';

        $grid->exporter((new GridExcelExporter($grid, $heading, $name)));

        return $grid;
    }

    protected function detail($id)
    {
        $show = new Show(Booking::findOrFail($id));

        $show->panel()
            ->tools(function ($tools) {
                $tools->disableEdit();
                $tools->disableDelete();
            });

        $show->field('customer_name', __('Customer Name'));
        $show->field('customer_email', __('Email'));
        $show->field('customer_phone', __('Phone'));
        $show->field('booking_date', __('Date'));
        $show->field('booking_time', __('Time'));
        $show->field('notes', __('Notes'));
        $show->field('payment_status', __('Payment Status'));
        $show->field('status', __('Status'));
        $show->field('created_at', __('Created at'));

        $show->bookingItems('Dịch vụ đã chọn', function ($bookingItem) {
            $bookingItem->disableBatchActions();
            $bookingItem->disableActions();
            $bookingItem->disableCreateButton();
            $bookingItem->disableExport();
            $bookingItem->disableFilter();
            $bookingItem->disableRowSelector();
            $bookingItem->disablePerPageSelector();
            $bookingItem->disableTools();
            $bookingItem->disablePagination();

            $bookingItem->resource('/admin/booking-items'); // đường dẫn resource của bạn

            $bookingItem->service()->name('Tên dịch vụ'); // lấy từ quan hệ service
            $bookingItem->quantity('Số lượng');
            $bookingItem->service()->price('Giá');
        });


        return $show;
    }
}
