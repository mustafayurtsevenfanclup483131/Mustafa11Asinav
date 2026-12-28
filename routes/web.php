<?php

use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\PublicController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/yazi/{post:slug}', [PublicController::class, 'show'])->name('post.show');
Route::post('/yazi/{post}/yorum', [PublicController::class, 'comment'])->name('comments.store');
Route::get('/arama', [PublicController::class, 'search'])->name('search');
Route::get('/rss', [PublicController::class, 'rss'])->name('rss');

Route::view('/giris', 'auth.login')->name('login');
Route::post('/giris', function (Request $request) {
    $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required']]);
    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended('/admin');
    }
    return back()->withErrors(['email' => 'E-posta veya parola hatalı.'])->onlyInput('email');
});
Route::post('/cikis', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');
Route::view('/kayit', 'auth.register')->name('register');
Route::post('/kayit', function (Request $request) {
    $data = $request->validate(['name' => ['required', 'max:80'], 'email' => ['required', 'email', 'unique:users,email'], 'password' => ['required', 'min:8', 'confirmed']]);
    $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($data['password']), 'role' => 'user']);
    Auth::login($user);
    return redirect('/');
});

Route::middleware(['auth', 'role:admin|editor'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => view('admin.dashboard'))->name('dashboard');
    Route::resource('posts', PostController::class)->except(['show']);

    Route::middleware('role:admin')->group(function () {
        Route::get('/users', function () {
            return view('admin.users.index', ['users' => User::latest()->paginate(20)]);
        })->name('users.index');

        Route::post('/users', function (Request $request) {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:80'],
                'email' => ['required', 'email', 'unique:users,email'],
                'password' => ['required', 'string', 'min:4'],
                'role' => ['required', 'in:user,editor,admin'],
            ]);
            User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'],
            ]);
            return redirect()->route('admin.users.index')->with('success', 'Kullanıcı eklendi.');
        })->name('users.store');

        Route::delete('/users/{user}', function (User $user) {
            abort_if(Auth::id() === $user->id, 403, 'Kendi hesabınız silemezsiniz.');
            $user->delete();
            return back()->with('success', 'Kullanıcı silindi.');
        })->name('users.destroy');
    });
});
