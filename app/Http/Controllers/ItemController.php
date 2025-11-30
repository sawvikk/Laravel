<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use Inertia\Inertia;

class ItemController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required'
        ]);

        Item::create($validated);

        return Inertia::location(route('item.index'));
    }

    public function index(){
        $items = Item::all();
        return Inertia::render('Itemlist',['things'=>$items]);
    }
}
