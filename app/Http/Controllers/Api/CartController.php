<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Service;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $params = $this->getPaginationParams($request);
        
        $total = Cart::count();
        $data = Cart::with(['item.service.category'])
            ->offset($params['offset'])
            ->limit($params['limit'])
            ->get();
        
        return $this->formatResponse($this->formatPaginatedResponse(
            $data, 
            $total, 
            $params['page'], 
            $params['limit']
        ));
    }

    public function store(ServiceRequest $request)
    {
        $promotion = Service::create($request->validated());

        return $this->formatResponse($promotion, 'Service created successfully', 201);
    }

    public function show($id)
    {
        $promotion = Service::findOrFail($id);

        return $this->formatResponse($promotion);
    }

    public function update(ServiceRequest $request, $id)
    {
        $promotion = Service::findOrFail($id);

        $promotion->update($request->validated());

        return $this->formatResponse($promotion, 'Service updated successfully');
    }

    public function destroy($id)
    {
        $promotion = Service::findOrFail($id);

        $promotion->delete();

        return $this->formatResponse(null, 'Service deleted successfully', 204);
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
