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
            'command' => 'required|string|in:migrate --force,migrate:status,queue:table,queue:work --stop-when-empty,queue:monitor database:default,queue:failed,queue:retry all,queue:flush,queue:restart,schedule:run,schedule:list,backup:run,storage:link,optimize:clear,cache:clear,config:clear,config:cache,view:clear,route:clear,route:cache',
        ]);

        $expectedPassword = env('ADMIN_COMMAND_PASSWORD', 'BR@2026');
        if (!hash_equals((string) $expectedPassword, (string) $request->input('password'))) {
            return back()->with('error', 'Invalid command password.');
        }

        $cmd = $request->input('command');
        if ($cmd === 'migrate --force') {
            Artisan::call('migrate', ['--force' => true]);
        } elseif ($cmd === 'queue:work --stop-when-empty') {
            Artisan::call('queue:work', ['--stop-when-empty' => true, '--max-time' => 50]);
        } elseif ($cmd === 'queue:monitor database:default') {
            Artisan::call('queue:monitor', ['queues' => 'database:default']);
        } elseif ($cmd === 'queue:retry all') {
            Artisan::call('queue:retry', ['id' => ['all']]);
        } else {
            Artisan::call($cmd);
        }
        $output = trim(Artisan::output());

        return back()
            ->with('success', 'Command "' . $cmd . '" executed.')
            ->with('command_output', $output ?: 'Command completed with no output.');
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
