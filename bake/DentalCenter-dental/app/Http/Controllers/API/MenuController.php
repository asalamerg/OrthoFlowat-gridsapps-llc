<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Models\UserfulLink;
use Harimayco\Menu\Facades\Menu;

class MenuController extends AppBaseController
{
    public function getAllMenu()
    {
        try {
            $menus =Menu::getByName('main');
            return $this->sendResponse(
                $menus,
                __('lang.api.retrieved', ['model' => __('menus.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getMenuDetails($id)
    {
        try {
            $menu = Menu::get($id);
            if (empty($menu)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('menus.singular')])
                );
            }

            return $this->sendResponse(
                $menu,
                __('lang.api.retrieved', ['model' => __('menus.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

}
