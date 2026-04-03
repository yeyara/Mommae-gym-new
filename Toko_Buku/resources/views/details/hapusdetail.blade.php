// app/Http/Controllers/DetailController.php (Tambahkan method ini)

    public function confirmDestroy(Detail $detail)
    {
        $detail->load('book');
        return view('details.hapus', compact('detail'));
    }

### Tambahan di `routes/web.php`

```php
// routes/web.php (Tambahkan route ini)
Route::get('/details/{detail}/confirm-delete', [DetailController::class, 'confirmDestroy'])->name('details.confirm_delete');

### View Konfirmasi Hapus (`details/hapus.blade.php`)


http://googleusercontent.com/immersive_entry_chip/2

Anda sekarang memiliki `DetailController` yang terpisah dan *view* konfirmasi hapus yang dedikasi!