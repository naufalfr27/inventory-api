<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemRequest;
use App\Models\Item;
use App\Services\ItemService;
use Illuminate\Http\Request;
use App\Http\Resources\ItemResource;

class ItemController extends Controller
{
    // Constructor Injection, agar service bisa dipakai di semua method
    protected $itemService;

    public function __construct(ItemService $itemService)
    {
        $this->itemService = $itemService;
    }

    public function store(ItemRequest $request)
    {
        $data = $request->validated();

        $image = $request->file('image_path');

        $item = $this->itemService->createItem($data, $image);

        return response()->json([
            'message' => 'Item created successfully',
            'data' => $item,
        ], 201);
    }

    // DENGAN SERVICE LEWEAT PARAMETER/METHOD INJECTION
    // public function store(ItemRequest $request, ItemService $itemService)
    // {
    //     $data = $request->validated();

    //     $image = $request->file('image_path');

    //     $item = $itemService->createItem($data, $image);

    //     return response()->json([
    //         'message' => 'Item created successfully',
    //         'data' => $item,
    //     ], 201);
    // }

    // CARA TANPA SERVICE
    // public function store(ItemRequest $request, ItemService $itemService)
    // {
    //     $validate = $request->validated(); 
        
    //     if($request->hasFile('image_path')) { 
    //         $path = $request->file('image_path')->store('images', 'public'); 
    //         $validate['image_path'] = $path; 
    //     } 
        
    //     $item = Item::create($validate);

    //     return response()->json([
    //         'message' => 'Item created successfully',
    //         'data' => $item,
    //     ], 201);
    // }

    public function update(ItemRequest $request, Item $item)
    {
        $data = $request->validated();

        $image = $request->file('image_path');

        $updatedItem = $this->itemService->updateItem($item, $data, $image);

        return response()->json([
            'message' => 'Item updated successfully',
            'data' => $updatedItem,
        ], 200);
    }

    public function index()
    {
        $items = Item::all();

        // Bungkus pakai Resource (pakai collection karena datanya banyak)
        return ItemResource::collection($items);
    }

    public function show(Item $item)
    {
        // Bungkus pakai Resource (pakai make/new karena datanya cuma satu)
        return new ItemResource($item);
    }
}
