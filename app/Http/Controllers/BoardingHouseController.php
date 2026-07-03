<?php

namespace App\Http\Controllers;

use App\Interface\BoardingHouseRepositoryInterface;
use App\Interface\CategoryRepositoryInterface;
use App\Interface\CityRepositoryInterface;
use Illuminate\Http\Request;

class BoardingHouseController extends Controller
{

    private CityRepositoryInterface $cityRepository;
    private CategoryRepositoryInterface $categoryRepository;
    private BoardingHouseRepositoryInterface $boardingHouseRepository;

    public function __construct(
        CityRepositoryInterface $cityRepository,
        CategoryRepositoryInterface $categoryRepository,
        BoardingHouseRepositoryInterface $boardingHouseRepository
    ) {
        $this->cityRepository = $cityRepository;
        $this->categoryRepository = $categoryRepository;
        $this->boardingHouseRepository = $boardingHouseRepository;
    }

    public function show($slug)
    {
        $boardingHouse = $this->boardingHouseRepository->getBoardingHousesBySlug($slug);

        if (!$boardingHouse) {
            abort(404);
        }

        return view('pages.boarding-house.show', compact('boardingHouse'));
    }

    public function rooms($slug)
    {
        $boardingHouse = $this->boardingHouseRepository->getBoardingHousesBySlug($slug);
        return view('pages.rooms.show', compact('boardingHouse'));
    }

    public function findResult(Request $request)
    {
        $boardingHouses = $this->boardingHouseRepository->getAllBoardingHouses(
            $request->search, $request->city, $request->category
        );
        $cities = $this->cityRepository->getAllCities();
        $categories = $this->categoryRepository->getAllCategories();
        $selectedCity = $request->city ? $this->cityRepository->getCityBySlug($request->city) : null;
        $selectedCategory = $request->category ? $this->categoryRepository->getCategoryBySlug($request->category) : null;

        return view('pages.boarding-house.index', compact(
            'boardingHouses', 'cities', 'categories', 'selectedCity', 'selectedCategory'
        ));
    }

    public function searchKos(Request $request)
    {
        $boardingHouses = $this->boardingHouseRepository->getAllBoardingHouses($request->search, null, null);
        $cities = $this->cityRepository->getAllCities();
        $categories = $this->categoryRepository->getAllCategories();

        return view('pages.boarding-house.index', compact('boardingHouses', 'cities', 'categories'));
    }
}