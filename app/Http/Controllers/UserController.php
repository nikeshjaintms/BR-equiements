<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\ProductDetails;
use App\Models\Gallery;
use App\Models\ClientDetails;
use App\Models\ClientCategory;
use App\Models\ClientSubCategory;
use App\Models\PageSeo;
use App\Models\Blog;
use App\Models\Popup;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $products = Products::all();
        $galleries = Gallery::latest()->take(8)->get();
        $seo = PageSeo::getForPage('home');
        $popup = Popup::where('is_active', true)->latest()->first();
        return view('index', compact('products', 'galleries', 'seo', 'popup'));
    }

    public function about_us(Request $request)
    {
        $seo = PageSeo::getForPage('about_us');
        return view('about_us', compact('seo'));
    }

    public function product($slug = null)
    {
        if ($slug instanceof Products) {
            $product = $slug;
        } elseif (is_string($slug) && !empty($slug)) {
            $product = Products::where('slug', $slug)->first();
        } else {
            $product = Products::first();
        }

        if (!$product) {
            $product = Products::first();
        }

        $productDetail = null;
        if ($product) {
            $productDetail = ProductDetails::with('getProduct')->where('product', $product->id)->first();
        }

        $allProducts = Products::all();
        $seo = (object) [
            'meta_title' => $product->meta_title ?? 'Industrial Hydraulic Goods Lift Manufacturer | B.R. Equipments',
            'meta_description' => $product->meta_description ?? 'Custom Hydraulic Goods Lifts built for heavy industrial loads (500 kg to 25 Tons). Low maintenance, power-efficient, & flameproof options. Request a quote today!',
            'meta_keywords' => $product->meta_keywords ?? 'industrial hydraulic goods lift, hydraulic goods lift, custom material hoist, 25 ton lift, flameproof lift',
            'canonical_url' => url('/product/' . ($product->slug ?? 'hydraulic-goods-lift')),
            'og_title' => $product->meta_title ?? 'Industrial Hydraulic Goods Lift Manufacturer | B.R. Equipments',
            'og_description' => $product->meta_description ?? 'Custom Hydraulic Goods Lifts built for heavy industrial loads (500 kg to 25 Tons). Low maintenance, power-efficient, & flameproof options. Request a quote today!',
        ];
        return view('product', compact('product', 'productDetail', 'allProducts', 'seo'));
    }

    public function our_clients($slug = null)
    {
        $allClientCategories = ClientCategory::all();

        if ($slug) {
            $clientCategory = ClientCategory::where('slug', $slug)->first();
        } else {
            $clientCategory = ClientCategory::first();
        }

        if (!$clientCategory && $allClientCategories->isNotEmpty()) {
            $clientCategory = $allClientCategories->first();
        }

        if (!$clientCategory) {
            abort(404);
        }

        $clientSubCategories = ClientSubCategory::with('getClientDetails')->where('category_id', $clientCategory->id)->get();
        $seo = PageSeo::getForPage('our_clients');

        return view('our_clients', compact('clientCategory', 'clientSubCategories', 'allClientCategories', 'seo'));
    }

    public function image_gallery(Request $request)
    {
        $galleries = Gallery::latest()->get();
        $seo = PageSeo::getForPage('image_gallery');
        return view('gallery', compact('galleries', 'seo'));
    }

    public function blogs(Request $request)
    {
        $query = Blog::published()->latest();

        if ($request->filled('category')) {
            $query->where('category', $request->query('category'));
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $blogs = $query->paginate(9)->withQueryString();
        $categories = Blog::published()->select('category')->distinct()->pluck('category')->filter()->values();
        $recentBlogs = Blog::published()->latest()->take(5)->get();
        
        $seo = PageSeo::getForPage('blogs');
        if (!$seo || empty($seo->meta_title)) {
            $seo = (object) [
                'meta_title' => 'Technical Articles & Industrial Hydraulic Lift Insights | B. R. Equipments',
                'meta_description' => 'Explore technical guides, industrial hoist safety standards, maintenance insights, and heavy material handling innovations from B. R. Equipments.',
                'meta_keywords' => 'hydraulic lift articles, industrial hoist guide, hydraulic goods lift maintenance, industrial material elevator blog',
                'canonical_url' => url('/blogs'),
                'og_title' => 'Technical Articles & Industrial Hydraulic Lift Insights | B. R. Equipments',
                'og_description' => 'Explore technical guides, industrial hoist safety standards, maintenance insights, and heavy material handling innovations from B. R. Equipments.',
            ];
        }

        $products = Products::all();
        return view('blogs', compact('blogs', 'categories', 'recentBlogs', 'seo', 'products'));
    }

    public function blog_detail($slug)
    {
        $blog = Blog::published()->where('slug', $slug)->firstOrFail();
        $recentBlogs = Blog::published()->where('id', '!=', $blog->id)->latest()->take(4)->get();
        $relatedBlogs = Blog::published()->where('id', '!=', $blog->id)->where('category', $blog->category)->latest()->take(3)->get();
        if ($relatedBlogs->isEmpty()) {
            $relatedBlogs = $recentBlogs->take(3);
        }

        $products = Products::all();

        $seo = (object) [
            'meta_title' => !empty($blog->meta_title) ? $blog->meta_title : ($blog->title . ' | B. R. Equipments'),
            'meta_description' => !empty($blog->meta_description) ? $blog->meta_description : ($blog->short_description ?? Str::limit(strip_tags($blog->description), 160)),
            'meta_keywords' => !empty($blog->meta_keywords) ? $blog->meta_keywords : 'hydraulic lift, industrial goods elevator, vertis engineering',
            'canonical_url' => url('/blog/' . $blog->slug),
            'og_title' => !empty($blog->meta_title) ? $blog->meta_title : $blog->title,
            'og_description' => !empty($blog->meta_description) ? $blog->meta_description : ($blog->short_description ?? Str::limit(strip_tags($blog->description), 160)),
            'og_image' => $blog->image ? asset('uploads/blogs/' . $blog->image) : asset('img/services/direct_system_on_struture.jpg'),
        ];

        return view('blog_detail', compact('blog', 'recentBlogs', 'relatedBlogs', 'seo', 'products'));
    }

    public function contact_us(Request $request)
    {
        $seo = PageSeo::getForPage('contact_us');
        return view('contact_us', compact('seo'));
    }
}
