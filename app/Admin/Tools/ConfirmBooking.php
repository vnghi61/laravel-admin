<?php

namespace App\Admin\Tools;

use Encore\Admin\Actions\RowAction;
use Illuminate\Database\Eloquent\Model;

class ConfirmBooking extends RowAction
{
    public $name = 'Xác nhận';

    public function handle(Model $model)
    {
        $model->status = 'confirmed';
        $model->save();

        return $this->response()->success('Booking đã được xác nhận!')->refresh();
    }

    public function dialog()
    {
        return $this->confirm('Xác nhận booking?');
    }
}
