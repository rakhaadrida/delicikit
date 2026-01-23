<?php

namespace App\Utilities\Services;

use App\Models\Price;
use App\Models\ProductPrice;
use App\Utilities\Constant;

class PriceService
{
    public static function getGeneralPrice() {
        return Price::query()
            ->where('type', Constant::PRICE_TYPE_GENERAL)
            ->first();
    }

    public static function getOfflinePrice() {
        return Price::query()
            ->where('type', Constant::PRICE_TYPE_OFFLINE)
            ->first();
    }

    public static function getOnlinePrice() {
        return Price::query()
            ->where('type', Constant::PRICE_TYPE_ONLINE)
            ->first();
    }

    public static function updateExistingPrice($type) {
        if($type == Constant::PRICE_TYPE_OFFLINE) {
            $offlinePrice = static::getOfflinePrice();
            $offlinePrice?->update([
                'type' => Constant::PRICE_TYPE_GENERAL
            ]);
        } else if($type == Constant::PRICE_TYPE_ONLINE) {
            $onlinePrice = static::getOnlinePrice();
            $onlinePrice?->update([
                'type' => Constant::PRICE_TYPE_GENERAL
            ]);
        }
    }

    public static function restoreProductPricesByPriceId($priceId) {
        $prices = ProductPrice::onlyTrashed()
            ->where('is_updated', 0)
            ->whereHas('pricing', function($query) {
                $query->where('is_destroy', 0);
            });;

        if($priceId) {
            $prices->where('price_id', $priceId);
        }

        $prices->restore();

        return true;
    }
}
