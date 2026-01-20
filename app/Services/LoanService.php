<?php
namespace App\Services;

use App\Models\Item;
use App\Models\Loan;

class LoanService
{
  public function createLoan(array $data, $userId)
  {
    $item = Item::findOrFail(($data['item_id']));

    // cek stock
    if($item->available_stock > 0) {
      // masukan id user yang meminjam
      $data['user_id'] = $userId;

      // ubah status menjadi pending
      $data['status'] = 'pending';

      // kurangi stock
      $item->decrement('available_stock');

      // simpan data peminjaman (loan)
      $loan = Loan::create($data);

      return $loan;
    } 
    
    return false;    
  }

  public function getLoan($user)
  {
    if($user->role === 'admin') {
      return Loan::with('item')->latest()->get();
    }

    return Loan::with('item')->where('user_id', $user->id)->latest()->get();
  }

  public function returnLoan($loan)
  {
    if($loan->status !== 'returned') {
      $loan->status = 'returned';
      $loan->return_date = now();
      $loan->save();

      // tambahkan stock kembali dengan relasi item
      $loan->item->increment('available_stock');

      return true;
    }

    return false;
  }
}