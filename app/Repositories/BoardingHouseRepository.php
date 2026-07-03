<?php

namespace App\Repositories;

use App\Interface\BoardingHouseRepositoryInterface;
use App\Models\BoardingHouse;
use App\Models\Room;

class BoardingHouseRepository implements BoardingHouseRepositoryInterface
{
    public function getAllBoardingHouses($search = null, $city = null, $category = null)
    {
        $query = BoardingHouse::query()->with(['city', 'category', 'bonuses', 'testimonials', 'rooms']);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (!empty($city)) {
            $query->whereHas('city', fn($q) => $q->where('slug', $city));
        }

        if (!empty($category)) {
            $query->whereHas('category', fn($q) => $q->where('slug', $category));
        }

        return $query->get();
    }



    public function getPopularBoardingHouses($limit = 5)
    {
        return BoardingHouse::withCount('transaction')
            ->orderByDesc('transaction_count')
            ->take($limit)
            ->get();
    }


    public function getBoardingHousesByCategorySlug($slug)
    {
        return BoardingHouse::whereHas('category', function (\Illuminate\Database\Eloquent\Builder $query) use ($slug) {
            $query->where('slug', $slug);
        })->get();
    }

    public function getBoardingHousesByCitySlug($slug)
    {
        return BoardingHouse::whereHas('city', function (\Illuminate\Database\Eloquent\Builder $query) use ($slug) {
            $query->where('slug', $slug);
        })->get();
    }

    public function getBoardingHousesBySlug($slug)
    {
        return BoardingHouse::with([
            'city',
            'category',
            'bonuses',
            'testimonials',
            'rooms.images'
        ])->where('slug', $slug)->first();
    }

    public function getBoardingHousesByRoomId($id)
    {
        return Room::find($id);
    }
}
