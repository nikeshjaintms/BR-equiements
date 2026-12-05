<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Artisan;
use App\Models\Products;
use App\Models\ProductDetails;
use App\Models\ClientCategory;
use App\Models\ClientSubCategory;
use App\Models\ClientDetails;
use App\Models\Gallery;

class AdminController extends Controller
{
    public function runCommand(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
            'command' => 'required|string|in:migrate --force,optimize:clear,cache:clear,view:clear,route:clear',
        ]);

        $expectedPassword = env('ADMIN_COMMAND_PASSWORD', 'BR@2026');
        if (!hash_equals((string) $expectedPassword, (string) $request->input('password'))) {
            return back()->with('error', 'Invalid command password.');
        }

        $cmd = $request->input('command');
        if ($cmd === 'migrate --force') {
            Artisan::call('migrate', ['--force' => true]);
        } else {
            Artisan::call($cmd);
        }
        $output = trim(Artisan::output());

        return back()->with('success', 'Command "' . $request->input('command') . '" executed. ' . ($output ?: 'Done.'));
    }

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
