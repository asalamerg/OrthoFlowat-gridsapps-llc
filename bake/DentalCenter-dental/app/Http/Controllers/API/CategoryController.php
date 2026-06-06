<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends AppBaseController
{
    public function getAllCategories(){
        try{
            $categories = Category::paginate(10);
            $categories_resources= CategoryResource::collection($categories)->response()->getData(true);

            return $this->sendResponse(
                $this->formatDataAPI('categories', $categories_resources),
                __('lang.api.retrieved', ['model' => __('categories.plural')])
            );
        }catch (\Exception $exception){
            return $this->sendError($exception->getMessage());

        }
    }

    public function getCategoryDetails($id){
        try{

            /** @var  Category $category */
            $category = Category::with(['blogs'])->find($id);

            if (empty($category)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('categories.singular')])
                );
            }
            return $this->sendResponse(
                new CategoryResource($category),
                __('lang.api.retrieved', ['model' => __('categories.singular')])
            );
        }catch (\Exception $exception){
            return $this->sendError($exception->getMessage());

        }
    }
}
