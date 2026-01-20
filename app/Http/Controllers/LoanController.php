<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoanRequest;
use App\Http\Resources\LoanResource;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use App\Services\LoanService;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    // dengan service
    protected $loanService;

    public function __construct(LoanService $loanService)
    {
        $this->loanService = $loanService;
    }

    public function store(LoanRequest $request)
    {
        $data = $request->validated();

        $user = $request->user()->id;

        $loan = $this->loanService->createLoan($data, $user);

        if($loan) {
            return response()->json([
                'message' => 'Loan created successfully',
                'data' => $loan,
            ], 201);
        } else {
            return response()->json([
                'message' => 'Item is out of stock',
            ], 400);
        }
    }
    
    // tanpa service
    // public function store(LoanRequest $request)
    // {
    //     $data = $request->validated();
    //     $user = $request->user()->id;

    //     // Cari Barang: Ambil data barang berdasarkan item_id yang dikirim.
    //     $item = Item::findOrFail(($data['item_id']));

    //     // cek stock
    //     if($item->available_stock > 0) {
    //         // masukan id user yang meminjam
    //         $data['user_id'] = $user;

    //         // ubah status menjadi pending
    //         $data['status'] = 'pending';

    //         // kurangi stock
    //         $item->decrement('available_stock');

    //         // simpan data peminjaman (loan)
    //         $loan = Loan::create($data);
            
    //         return response()->json([
    //             'message' => 'Loan created successfully',
    //             'data' => $loan,
    //         ], 201);
    //     } else {
    //         return response()->json([
    //             'message' => 'Item is out of stock',
    //         ], 400);
    //     }        
    // }

    public function index(Request $request)
    {
        $user = $request->user();

        $loans = $this->loanService->getLoan($user);

        return LoanResource::collection($loans);

        // if($user->role === 'admin') {
        //     $loans = Loan::with('item')->get();
        //     return response()->json([
        //         'message' => 'List of all loans',
        //         'data' => $loans,
        //     ], 200);
        // } else {
        //     $loans = Loan::with('item')->where('user_id', $user->id)->get();
        //     return response()->json([
        //         'message' => 'List of all loans',
        //         'data' => $loans,
        //     ], 200);
        // }
    }

    public function returnItem(Request $request, Loan $loan)
    {
        $returned = $this->loanService->returnLoan($loan);
        
        if($returned) {
            return response()->json([
                'message' => 'Item returned successfully',
            ], 200);
        } else {
            return response()->json([
                'message' => 'Item has been returned',
            ], 400);
        }
    }
}
