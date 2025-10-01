<?php

namespace App\Admin\Tools;

use Encore\Admin\Actions\RowAction;
use Illuminate\Database\Eloquent\Model;

class CancelBooking extends RowAction
{
    public $name = 'Hủy';

    public function handle(Model $model)
    {
        $model->status = 'cancelled';
        $model->save();

        return $this->response()->success('Booking đã được hủy!')->refresh();
    }

    public function dialog()
    {
        return $this->confirm('Hủy booking?');
    }
}
