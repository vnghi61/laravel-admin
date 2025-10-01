<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Promotion extends Model
{
    protected $fillable = [
        'image', 'name', 'code', 'description', 'status', 'type',
        'minimum_order', 'max_amount', 'value', 'start_date',
        'end_date', 'total_quantity', 'total_quantity_per_user'
    ];

    public function isValidFor($isPromotionUser=false, $userId = null, $orderAmount): array
    {
        $now = Carbon::now();

        // 1. Check status
        if ($this->status !== 'active') {
            return [false, 'Promotion is not active'];
        }

        // 2. Check date range
        if ($now->lt($this->start_date) || $now->gt($this->end_date)) {
            return [false, 'Promotion is expired or not started yet'];
        }

        // 3. Check minimum order
        if ($orderAmount < $this->minimum_order) {
            return [false, "Minimum order amount must be {$this->minimum_order}"];
        }

        if($isPromotionUser){
            $checkQuantity = PromotionUser::where('user_id', $userId)->where('promotion_id', $this->id)->first();
            if($checkQuantity->quantity == 0){
                return [false, 'Promotion has reached maximum usage'];
            }
        }
        else{
            if($this->total_quantity == 0){
                return [false, 'Promotion has reached maximum usage'];
            }

            // 4. Check total quantity (global)
            $usedCount = PromotionBooking::where('promotion_id', $this->id)->count();
            if ($usedCount >= $this->total_quantity) {
                return [false, 'Promotion has reached maximum usage'];
            }
    
            // 5. Check total quantity per user
            if($userId){
                $userUsedCount = PromotionBooking::where('promotion_id', $this->id)
                    ->where('user_id', $userId)
                    ->count();
                if ($userUsedCount >= $this->total_quantity_per_user) {
                    return [false, 'You have reached maximum usage for this promotion'];
                }
            }
        }

        // 6. Tính discount
        $discount = 0;
        if ($this->type === 'percentage') {
            $discount = $orderAmount * ($this->value / 100);
            if ($this->max_amount && $discount > $this->max_amount) {
                $discount = $this->max_amount;
            }
        } elseif ($this->type === 'fixed') {
            $discount = min($this->value, $orderAmount); // không giảm quá giá trị đơn
        }

        return [true, 'Promotion applied successfully', $discount];
    }
}
