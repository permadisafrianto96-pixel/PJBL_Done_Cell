
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;

use App\Http\Controllers\RepairController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\PhoneModelController;
use App\Http\Controllers\Admin\DamageController;

use App\Models\User;
use App\Models\RepairRequest;


// =========================
// LANDING
// =========================

Route::get('/', function () {
    return view('landing.index');
});


// =========================
// LOGIN
// =========================

Route::get('/login', function () {
    return view('auth.login');
});

Route::post('/login', function (Illuminate\Http\Request $request) {

    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput();
    }

    session([
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'address' => $user->address,
        ],
    ]);

    return redirect('/customer/home');

})->name('login');


// =========================
// REGISTER
// =========================

Route::get('/register', function () {
    return view('register');
});

Route::post('/register', function (Illuminate\Http\Request $request) {

    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
        'address' => 'required|string',
    ]);

    $user = User::create([
        'name' => $request->name,
        'phone' => $request->phone,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'address' => $request->address,
    ]);

    session([
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ],
    ]);

    return redirect('/customer/home');
});


// =========================
//  HOME
// =========================

Route::get('/customer/home', function () {
    return view('customer.home');
});

Route::get('/about', function () {
    return view('customer.about');
});


// =========================
// REPAIR FLOW
// =========================

Route::get('/select-brand', [RepairController::class, 'selectBrand']);

Route::post('/select-brand', [RepairController::class, 'selectBrandStore']);

Route::get('/select-model', [RepairController::class, 'selectModel']);

Route::get('/select-category', [RepairController::class, 'selectCategory']);

Route::get('/demage-list', [RepairController::class, 'damageList']);

Route::get('/damage-detail/{id}', [RepairController::class, 'damageDetail']);

Route::post('/repair-request', [RepairController::class, 'repairRequest']);

Route::get('/waiting-fixed-price', function () {
    return view('menunggu-harga-tetap');
});

Route::get('/notifications', [RepairController::class, 'notifications']);

Route::get('/fixed-price', [RepairController::class, 'fixedPrice']);


// =========================
// PAYMENT
// =========================

Route::get('/payment-method', function () {
    return view('metode-pembayaran');
});

Route::get('/bank-transfer', function () {
    return view('transfer-bank');
});

Route::post('/bank-transfer', [RepairController::class, 'bankTransfer']);

Route::get('/pay-on-site', function () {
    return view('bayar-di-tempat');
});


// =========================
// CUSTOMER
// =========================

Route::get('/repair-history', function () {
    return view('riwayat-perbaikan');
});

Route::get('/profile', function () {
    return view('customer.profile');
});


// =========================
// ADMIN 
// =========================

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});

Route::get('/admin/master', function () {
    return view('admin.master');
});


// =========================
// ADMIN MASTER 
// =========================

Route::resource('/admin/phone-models', PhoneModelController::class);

Route::resource('/admin/brands', BrandController::class);

Route::resource('/admin/damages', DamageController::class);


// =========================
// REQUESTS
// =========================

Route::get('/admin/requests', function () {

    $repairRequests = RepairRequest::latest()->get();

    return view('admin.requests', compact('repairRequests'));

});

Route::get('/admin/requests/{id}', function ($id) {

    $repairRequest = RepairRequest::findOrFail($id);

    return view('admin.request-detail', compact('repairRequest'));

});


// =========================
// KONFIRMASI HP
// =========================

Route::post('/admin/requests/{id}/receive', function ($id) {

    $repairRequest = RepairRequest::findOrFail($id);

    $repairRequest->update([
        'status' => 'received',
    ]);

    return redirect('/admin/requests')->with(
        'success',
        'HP berhasil dikonfirmasi diterima.'
    );

});


// =========================
// ADMIN - UPDATE STATUS SERVIS
// =========================

Route::post('/admin/requests/{id}/update', function (
    Illuminate\Http\Request $request,
    $id
) {

    $repairRequest = RepairRequest::findOrFail($id);

    // STATUS MASIH DITERIMA ATAU SEDANG DIPERBAIKI
    if (in_array($repairRequest->status, ['received', 'in_progress'])) {

        $request->validate([
            'status' => 'required|in:received,in_progress,completed',
            'fixed_price' => 'nullable|numeric|min:1',
        ]);

        $allowedTransitions = [
            'received' => ['in_progress'],
            'in_progress' => ['completed'],
        ];

        if (
            $request->status !== $repairRequest->status &&
            !in_array(
                $request->status,
                $allowedTransitions[$repairRequest->status] ?? []
            )
        ) {
            return redirect('/admin/requests')->with(
                'error',
                'Perubahan status tidak diperbolehkan.'
            );
        }

        // JIKA STATUS DIUBAH MENJADI SELESAI
        if ($request->status === 'completed') {

            $request->validate([
                'fixed_price' => 'required|numeric|min:1',
            ]);

            $repairRequest->update([
                'status' => 'completed',
                'fixed_price' => $request->fixed_price,
            ]);

            return redirect('/admin/requests')->with(
                'success',
                'Status servis dan harga final berhasil disimpan.'
            );
        }

        // JIKA BELUM SELESAI, HANYA SIMPAN STATUS
        $repairRequest->update([
            'status' => $request->status,
        ]);

        return redirect('/admin/requests')->with(
            'success',
            'Status servis berhasil diperbarui.'
        );
    }

    // JIKA STATUS SUDAH SELESAI, ADMIN BISA MENYIMPAN HARGA
    if ($repairRequest->status === 'completed') {

        $request->validate([
            'fixed_price' => 'required|numeric|min:1',
        ]);

        $repairRequest->update([
            'fixed_price' => $request->fixed_price,
        ]);

        return redirect('/admin/requests')->with(
            'success',
            'Harga final berhasil diperbarui.'
        );
    }

    return redirect('/admin/requests')->with(
        'error',
        'Status request belum memungkinkan untuk diperbarui.'
    );

});



// =========================
// PENENTUAN HARGA
// =========================

Route::get('/admin/requests/{id}/price', function ($id) {

    $repairRequest = RepairRequest::findOrFail($id);

    return view('admin.set-price', compact('repairRequest'));

});

Route::post('/admin/requests/{id}/price', function (
    Illuminate\Http\Request $request,
    $id
) {

    $repairRequest = RepairRequest::findOrFail($id);

    if ($repairRequest->status !== 'completed') {
        return redirect('/admin/requests')->with(
            'error',
            'Harga final hanya dapat ditentukan setelah servis selesai.'
        );
    }

    $request->validate([
        'fixed_price' => 'required|numeric|min:1',
    ]);

    $repairRequest->update([
        'fixed_price' => $request->fixed_price,
    ]);

    return redirect('/admin/requests')->with(
        'success',
        'Harga final berhasil disimpan.'
    );

});

// =========================
// ADMIN OTHER PAGES
// =========================

Route::get('/admin/profile', function () {
    return view('admin.profile');
});

Route::get('/admin/payments', function () {

    $payments = RepairRequest::whereNotNull('proof_file')
        ->latest()
        ->get();

    return view('admin.payments', compact('payments'));

});

Route::get('/admin/notifications', function () {
    return view('admin.notifications');
});

Route::get('/admin/history', function () {
    return view('admin.history');
});


// =========================
// LANGUAGE
// =========================

Route::get('/language/{locale}', function ($locale) {

    if (!in_array($locale, ['id', 'eng'])) {
        abort(404);
    }

    session([
        'locale' => $locale
    ]);

    return redirect('/customer/home');

})->name('language');


// =========================
// TRACKING
// =========================

Route::get('/tracking', function () {

    $requestId = request('request_id');

    if (!$requestId) {
        abort(404);
    }

    $repairRequest = RepairRequest::where('request_id', $requestId)
        ->firstOrFail();

    return view('tracking.show', compact('repairRequest'));

});