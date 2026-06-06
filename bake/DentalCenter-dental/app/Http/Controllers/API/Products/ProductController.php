<?php

namespace App\Http\Controllers\API\Products;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class ProductController extends AppBaseController
{
    public function getAllProducts(){
        try{
            $products = Product::with('category')->latest()->paginate(10);
            $products_resources = ProductResource::collection($products)->response()->getData(true);
            return $this->sendResponse(
                $this->formatDataAPI('products', $products_resources),
                __('lang.api.retrieved', ['model' => __('products.plural')])
            );
        }catch (\Exception $exception){
            return $this->sendError($exception->getMessage());

        }
    }

    public function getProductsDetails($id){
        try{

            $product = Product::with('reviews')->find($id);
            if (empty($product)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('products.singular')])
                );
            }

            return $this->sendResponse(
                new ProductResource($product),
                __('lang.api.retrieved', ['model' => __('products.singular')])
            );

        }catch (\Exception $exception){
            return $this->sendError($exception->getMessage());

        }
    }

    public function make_review($id, Request $request)
    {
        /** @var Product $product */
        $product = Product::find($id);


        if (empty($product)) {
            return $this->sendError(
                __('lang.api.not_found', ['model' => __('models/products.singular')])
            );
        }


        $author = User::find($request->user()->id);
        $review = $request->review;
        $rate = $request->rate;


        $product->review($review, $author, $rate);
        return $this->sendResponse(
            new ProductResource(Product::with('reviews')->find($id)),
            __('lang.api.retrieved', ['model' => __('models/products.singular')])
        );
    }



}
