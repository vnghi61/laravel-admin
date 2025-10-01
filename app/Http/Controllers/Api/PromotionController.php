<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PromotionRequest;
use App\Models\Promotion;
use App\Models\PromotionUser;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index(Request $request)
    {
        return $this->formatResponse($this->paginateModel(Promotion::class, $request));
    }

    public function store(PromotionRequest $request)
    {
        $promotion = Promotion::create($request->validated());

        return $this->formatResponse($promotion, 'Promotion created successfully', 201);
    }

    public function show($id)
    {
        $promotion = Promotion::findOrFail($id);

        return $this->formatResponse($promotion);
    }

    public function update(PromotionRequest $request, $id)
    {
        $promotion = Promotion::findOrFail($id);

        $promotion->update($request->validated());

        return $this->formatResponse($promotion, 'Promotion updated successfully');
    }

    public function destroy($id)
    {
        $promotion = Promotion::findOrFail($id);

        $promotion->delete();

        return $this->formatResponse(null, 'Promotion deleted successfully', 204);
    }

    public function checkPromotion(Request $request)
    {
        try {
            if ($request->promotion_code) {
                $promotion = Promotion::where('code', $request->promotion_code)
                            ->where('is_public', 1)
                            ->first();

                if ($promotion) {
                    $valid = $promotion->isValidFor(false,null, $request->subtotal);
                    if ($valid) {
                        return $this->formatResponse($promotion, 'Promotion valid', 200);
                    } else {
                        throw new \Exception('Promotion not valid');
                    }
                } else {
                    throw new \Exception('Promotion not found');
                }
            }
        } catch (\Throwable $th) {
            return $this->formatResponse([], 'Server Error: ' . $th, 500);
        }
    }

    public function myPromotion()
    {
        $user = auth('sanctum')->user();

        if ($user) {
            $promotionPrivate = PromotionUser::with('promotion')
                ->where('user_id', $user->id)
                ->get()
                ->pluck('promotion')
                ->map(function ($promo) {
                    $promo->from_user = true;
                    return $promo;
                });
        } else {
            $promotionPrivate = collect([]);
        }

        $promotionPublic = Promotion::where('is_public', 1)
            ->get()
            ->map(function ($promo) {
                $promo->from_user = false;
                return $promo;
            });

        $promotions = $promotionPrivate
        ->merge($promotionPublic)
        ->unique('id')
        ->values(); // reset lại index

        return $this->formatResponse($promotions);
    }
}
