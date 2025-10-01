<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Promotion;
use App\Models\PromotionBooking;
use App\Models\PromotionUser;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {   
        $user = $request->user();

        $data = Booking::where('user_id', $user->id)
                ->with(['bookingItems.service.category','invoice'])
                ->get();

        return $this->formatResponse($data, 'Get booking successfully', 200);
        
    }

    public function store(BookingRequest $request)
    {
        try {
            $booking = DB::transaction(function () use ($request) {
                $user = request()->user();
                
                $booking = $this->createBooking($request, $user);
                $subtotal = $this->processBookingItems($request->items, $booking->id);
                [$discount, $total] = $this->applyPromotion($request->from_user, $request->promotion_id, $user->id, $subtotal, $booking->id);
                
                $booking->update([
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'total'    => $total,
                ]);

                return $booking;
            });

            return $this->formatResponse($booking, 'Booking created successfully', 200);
        } catch (\Throwable $th) {
            return $this->formatResponse([], 'Booking created error: '.$th->getMessage(), 500);
        }
    }

    private function createBooking($request, $user)
    {
        return Booking::create([
            'customer_name'  => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'notes'          => $request->notes,
            'subtotal'       => 0,
            'discount'       => 0,
            'total'          => 0,
            'user_id'        => $user?->id,
            'booking_date'   => $request->booking_date,
            'booking_time'   => $request->booking_time,
        ]);
    }

    private function processBookingItems($items, $bookingId)
    {
        if (empty($items)) {
            throw new \Exception('No items found for booking.');
        }

        $subtotal = 0;
        foreach ($items as $item) {
            BookingItem::create([
                'service_id' => $item['service_id'],
                'booking_id' => $bookingId,
                'quantity'   => $item['quantity'],
            ]);

            $subtotal += $item['quantity'] * $item['price'];
            CartItem::where('service_id', $item['service_id'])->delete();
        }

        return $subtotal;
    }

    private function applyPromotion($isPromotionUser, $promotionId, $userId, $subtotal, $bookingId)
    {
        $request = request();
        
        $discount = 0;
        $total = $subtotal;

        if ($promotionId) {
            $promotion = Promotion::find($promotionId);
            
            if ($promotion) {
                $result = $promotion->isValidFor($isPromotionUser, $userId, $subtotal);
                $valid = $result[0];
                $message = $result[1];
                $discount = $result[2] ?? 0;
                
                if ($valid) {
                    $total = max(0, $subtotal - $discount);
                    
                    PromotionBooking::create([
                        'booking_id'   => $bookingId,
                        'promotion_id' => $promotion->id,
                    ]);

                    if($request->from_user){
                        PromotionUser::where('user_id', $userId)->where('promotion_id', $promotion->id)->update(['quantity' => DB::raw('quantity - 1')]);
                    }
                    else{
                        $promotion->total_quantity -= 1;
                        $promotion->save();
                    }

                } else {
                    throw new \Exception($message);
                }
            }
        }

        return [$discount, $total];
    }

    public function cancel(Request $request)
    {
        $booking = Booking::findOrFail($request->id);
        if($booking->status == 'cancelled') return $this->formatResponse(null, 'Booking already cancelled', 400);
        if($booking->status != 'peding') return $this->formatResponse(null, 'Booking can not cancel', 400);
        $booking->status = 'cancelled';
        $booking->save();

        return $this->formatResponse($booking, 'Booking cancelled successfully', 200);
    }

    public function addItemCart(Request $request)
    {
        try {
            $user = $request->user();

            $cart = Cart::firstOrCreate(
                ['user_id' => $user->id],
            );

        $cartItem = $cart->item()->where('service_id', $request->service_id)->first();

            if ($cartItem) {
                $cartItem->quantity += $request->quantity;
                $cartItem->save();
            } else {
                $cart->item()->create([
                    'service_id' => $request->service_id,
                    'quantity'   => $request->quantity,
                ]);
            }

            return $this->formatResponse($cart->load('item'), 'Thêm vào giỏ hàng thành công', 200);
        } catch (\Exception $e) {
            return $this->formatResponse(null, 'Server Error: ' . $e->getMessage(), 500);
        }
    }

    public function updateItemCart(Request $request){
        try {
            $cart = Cart::findOrFail($request->cartId);
            if($cart){
                $cartItem = CartItem::findOrFail($request->cartItemId);
                $cartItem->quantity = $request->quantity;
                $cartItem->save();
                
                return $this->formatResponse($cart->load('item'), 'Cập nhật giỏ hàng thành công', 200);
            }else{
                return $this->formatResponse(null, 'Không tìm thấy giỏ hàng', 404);
            }
        } catch (\Throwable $th) {
            return $this->formatResponse(null, 'Server Error: ' . $th->getMessage(), 500);
        }
    }
    public function deleteItemCart(Request $request){
        try {
            $cartItem = CartItem::findOrFail($request->id);
            if($cartItem){
                $cartItem->delete();
                
                return $this->formatResponse($cartItem, 'Xóa dịch vụ khỏi giỏ hàng thành công', 200);
            }else{
                return $this->formatResponse(null, 'Không tìm thấy dịch vụ trong giỏ hàng', 404);
            }
        } catch (\Throwable $th) {
            return $this->formatResponse(null, 'Server Error: ' . $th->getMessage(), 500);
        }
    }

}
