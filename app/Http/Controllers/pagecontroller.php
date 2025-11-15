<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class pagecontroller extends Controller
{
    public function index()
    {
        // In a real application, these would come from the database
        $newArrivals = [
            [
                'name' => 'Casual T-Shirt',
                'price' => 29.99,
                'image' => 'https://images.unsplash.com/photo-1525507119028-ed4c629a60a3'
            ],
            [
                'name' => 'Summer Dress',
                'price' => 49.99,
                'image' => 'https://images.unsplash.com/photo-1525507119028-ed4c629a60a3'
            ],
            [
                'name' => 'Denim Jacket',
                'price' => 79.99,
                'image' => 'https://images.unsplash.com/photo-1525507119028-ed4c629a60a3'
            ],
            [
                'name' => 'Classic Shoes',
                'price' => 89.99,
                'image' => 'https://images.unsplash.com/photo-1525507119028-ed4c629a60a3'
            ]
        ];

        $categories = [
            [
                'name' => "Men's Fashion",
                'image' => 'https://images.unsplash.com/photo-1525507119028-ed4c629a60a3'
            ],
            [
                'name' => "Women's Fashion",
                'image' => 'https://images.unsplash.com/photo-1525507119028-ed4c629a60a3'
            ],
            [
                'name' => 'Accessories',
                'image' => 'https://images.unsplash.com/photo-1525507119028-ed4c629a60a3'
            ]
        ];

        return view('welcome', [
            'newArrivals' => $newArrivals,
            'categories' => $categories
        ]);
    }

    public function welcome2()
    {
        // Similar data for welcome2 page, perhaps with variations
        $newArrivals = [
            [
                'name' => 'Stylish Hoodie',
                'price' => 39.99,
                'image' => 'https://images.unsplash.com/photo-1525507119028-ed4c629a60a3'
            ],
            [
                'name' => 'Elegant Blouse',
                'price' => 59.99,
                'image' => 'https://images.unsplash.com/photo-1525507119028-ed4c629a60a3'
            ],
            [
                'name' => 'Leather Jacket',
                'price' => 99.99,
                'image' => 'https://images.unsplash.com/photo-1525507119028-ed4c629a60a3'
            ],
            [
                'name' => 'Sneakers',
                'price' => 79.99,
                'image' => 'https://images.unsplash.com/photo-1525507119028-ed4c629a60a3'
            ]
        ];

        $categories = [
            [
                'name' => "Men's Fashion",
                'image' => 'https://images.unsplash.com/photo-1525507119028-ed4c629a60a3'
            ],
            [
                'name' => "Women's Fashion",
                'image' => 'https://images.unsplash.com/photo-1525507119028-ed4c629a60a3'
            ],
            [
                'name' => 'Accessories',
                'image' => 'https://images.unsplash.com/photo-1525507119028-ed4c629a60a3'
            ]
        ];

        return view('welcome2', [
            'newArrivals' => $newArrivals,
            'categories' => $categories
        ]);
    }

    public function category($slug)
    {
        // This would fetch products from a specific category
        return view('category', [
            'category' => $slug
        ]);
    }

    public function product($id)
    {
        // This would fetch a specific product's details
        return view('product', [
            'product' => $id
        ]);
    }

    public function cart()
    {
        // This would show the shopping cart
        return view('cart');
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function newsletter(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        // Here you would typically save the email to your subscribers list
        return back()->with('success', 'Thank you for subscribing to our newsletter!');
    }
}
