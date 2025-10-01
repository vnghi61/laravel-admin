<?php

namespace App\Admin\Tools;

use App\Models\Invoice;
use Encore\Admin\Actions\RowAction;
use Encore\Admin\Admin;
use Illuminate\Database\Eloquent\Model;

class AddPaymentBooking extends RowAction
{
    public $name = 'Thêm thanh toán';

    /**
     * Form hiển thị trong modal
     */
    public function form()
    {
        $totalPayAmount = Invoice::where('booking_id', $this->row->id)->sum('total_amount');
        
        $maxAmount = $this->row->total - $totalPayAmount;
        
        $this->select('payment_method', 'Phương thức thanh toán')
            ->options([
                'cash'   => 'Tiền mặt',
                'card'   => 'Thẻ',
                'momo'   => 'Momo',
                'bank'   => 'Chuyển khoản',
            ])
            ->required();

        $this->text('amount', 'Số tiền')
            ->required()
            ->help('Tối đa: ' . number_format($maxAmount) . ' VND');

        Admin::script("
        $(document).on('input', 'input[name=\"amount\"]', function() {
            let val = $(this).val().replace(/[^0-9]/g, '');
            if (val) {
                $(this).val(val.replace(/\B(?=(\d{3})+(?!\d))/g, ','));
            } else {
                $(this).val('');
            }
        });
    ");
    }

    /**
     * Xử lý khi submit form
     */
    public function handle(Model $model, $data)
    {
        $paymentMethod = $data['payment_method'];
        $amount = (int) str_replace([',', '.'], '', $data['amount']);

        $newInvoice = new Invoice();
        $newInvoice->invoice_number = $model->invoice_number;
        $newInvoice->booking_id = $model->id;
        $newInvoice->total_amount = $amount;
        $newInvoice->payment_method = $paymentMethod;
        $newInvoice->user_id = $model->user_id ?? auth()->id();
        $newInvoice->save();

        $newInvoice->invoice_number = 'HD-' . date('Ymd') . '-' . str_pad($newInvoice->id, 4, '0', STR_PAD_LEFT);
        $newInvoice->save();

        $totalPayAmount = Invoice::where('booking_id', $model->id)->sum('total_amount');

        if($totalPayAmount >= $model->total){
            $model->payment_status = 'paid';
            $model->save();
        }

        return $this->response()->success("Đã thêm thanh toán {$amount} bằng {$paymentMethod}")->refresh();
    }
}
