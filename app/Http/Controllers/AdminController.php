<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\ProductDetails;
use App\Models\ClientCategory;
use App\Models\ClientSubCategory;
use App\Models\ClientDetails;
use App\Models\Gallery;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $productsCount = Products::count();
        $productDetailsCount = ProductDetails::count();
        $clientCategoriesCount = ClientCategory::count();
        $clientSubCategoriesCount = ClientSubCategory::count();
        $clientDetailsCount = ClientDetails::count();
        $galleriesCount = Gallery::count();
        $recentClients = ClientDetails::latest()->take(6)->get();
        $recentProducts = Products::latest()->take(5)->get();

        return view('admin.index', compact(
            'productsCount',
            'productDetailsCount',
            'clientCategoriesCount',
            'clientSubCategoriesCount',
            'clientDetailsCount',
            'galleriesCount',
            'recentClients',
            'recentProducts'
        ));
    }
}
