<?php

namespace App\Http\Controllers\API\Products\Categories;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductCategoryResource;
use App\Models\ProductCategory;

class CategoryController extends AppBaseController
{
    public function getAllProductsCategories(){
        try{
            $categories = ProductCategory::paginate(10);
            $categories_resources = ProductCategoryResource::collection($categories)->response()->getData(true);
            return $this->sendResponse(
                $this->formatDataAPI('categories', $categories_resources),
                __('lang.api.retrieved', ['model' => __('categories.plural')])
            );
        }catch (\Exception $exception){
            return $this->sendError($exception->getMessage());

        }
    }

    public function getProductCategoryDetails($id){
        try{
            $category = ProductCategory::find($id);
            if (empty($category)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('categories.singular')])
                );
            }
            return $this->sendResponse(
                new ProductCategoryResource($category),
                __('lang.api.retrieved', ['model' => __('categories.singular')])
            );
        }catch (\Exception $exception){
            return $this->sendError($exception->getMessage());

        }
    }
}
