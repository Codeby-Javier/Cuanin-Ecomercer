<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with(['images', 'seller', 'kategori']);

        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where('nama', 'like', "%{$q}%");
        }

        if ($request->filled('kategori')) {
            $slug = $request->string('kategori');
            $query->whereHas('kategori', fn($q) => $q->where('slug', $slug));
        }

        if ($request->filled('harga_min')) {
            $query->where('harga', '>=', $request->integer('harga_min'));
        }

        if ($request->filled('harga_max')) {
            $query->where('harga', '<=', $request->integer('harga_max'));
        }

        if ($request->filled('sort')) {
            $sort = $request->string('sort');
            if ($sort === 'harga_asc') $query->orderBy('harga');
            elseif ($sort === 'harga_desc') $query->orderByDesc('harga');
            elseif ($sort === 'terbaru') $query->latest();
        } else {
            $query->latest();
        }

        $produk = $query->paginate(20)->withQueryString();
        $kategori = Kategori::orderBy('nama')->get();

        return view('home', compact('produk', 'kategori'));
    }

    public function show(string $slug)
    {
        $produk = Produk::with('images', 'seller', 'kategori')->where('slug', $slug)->firstOrFail();
        return view('produk.show', compact('produk'));
    }

    public function login()
    {
        $this->generateCaptcha();
        return view('auth.login');
    }

    public function doLogin(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'captcha' => ['required'],
        ]);
        if ((int) $request->input('captcha') !== (int) session('captcha_result')) {
            return back()->withErrors(['captcha' => 'Captcha salah'])->withInput();
        }
        $credentials = $request->only('email','password');
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            if (Auth::user()->is_suspended ?? false) {
                $reason = Auth::user()->suspended_reason ?: 'Akun sedang ditangguhkan, hubungi contact center untuk aktivasi kembali.';
                Auth::logout();
                return back()->withErrors(['email' => $reason])->onlyInput('email');
            }
            return redirect()->intended(route('home'));
        }
        $this->generateCaptcha();
        return back()->withErrors(['email' => 'Login gagal'])->onlyInput('email');
    }

    public function register()
    {
        $this->generateCaptcha();
        return view('auth.register');
    }

    public function doRegister(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'captcha' => 'required',
        ]);
        if ((int) $request->input('captcha') !== (int) session('captcha_result')) {
            return back()->withErrors(['captcha' => 'Captcha salah'])->withInput();
        }
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);
        Auth::login($user);
        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    // helper
    private function generateCaptcha(): void
    {
        $a = random_int(0, 9);
        $b = random_int(0, 9);
        $op = random_int(0, 1) ? '+' : '-';
        if ($op === '-' && $a < $b) {
            // pastikan hasil tidak negatif: swap
            [$a, $b] = [$b, $a];
        }
        $question = $op === '+' ? "$a+$b =" : "$a-$b =";
        $result = $op === '+' ? ($a + $b) : ($a - $b);
        session(['captcha_question' => $question, 'captcha_result' => $result]);
    }

}
