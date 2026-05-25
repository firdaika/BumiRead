<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class registerLoginController extends Controller
{
public function store(Request $request)
{
    $lat = $request->lat;
    $lng = $request->lng;
    $userKota = strtolower($request->kota);

    if (!$lat || !$lng) {
        return back()->withErrors([
            'alamat' => 'Harus ambil lokasi terlebih dahulu'
        ]);
    }

    $response = Http::get("https://nominatim.openstreetmap.org/reverse", [
        'lat' => $lat,
        'lon' => $lng,
        'format' => 'json',
        'addressdetails' => 1
    ]);

    $data = $response->json();
    $addr = $data['address'] ?? [];

    // ambil structured
    $city = strtolower($addr['city'] ?? $addr['town'] ?? $addr['village'] ?? '');
    $county = strtolower($addr['county'] ?? '');

    // normalisasi
    $cityNorm = str_replace('kota ', '', $city);
    $countyNorm = str_replace(['regency', 'kabupaten '], '', $county);

    // DETEKSI
    $isKotaBogor = str_contains($city, 'bogor');
    $isKabBogor = str_contains($county, 'bogor');
    // CEK LUAR BOGOR
    if (!$isKotaBogor && !$isKabBogor) {
        return back()->withErrors([
            'alamat' => 'Lokasi kamu di luar Bogor'
        ]);
    }

    // CEK SINKRONISASI
    if (
        ($userKota === 'kota bogor' && !$isKotaBogor) ||
        ($userKota === 'kabupaten bogor' && !$isKabBogor)
    ) {
        return back()->withErrors([
            'alamat' => 'Lokasi tidak sesuai dengan pilihan wilayah'
        ]);
    }

    // ✅ LOLOS
    // simpan user
}

 public function showRegister()
    {
        return view('register');
    }

    // Proses register
public function register(Request $request)
{
    // VALIDASI FORM
    $validator = Validator::make($request->all(), [
        'nama' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email',
        'password' => 'required|string|min:6',
        'kota' => 'required|string',
        'alamat' => 'required|string',
    ]);

    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }

    // VALIDASI GPS
    if (!$request->lat || !$request->lng) {
        return back()->withErrors([
            'alamat' => 'Harus ambil lokasi terlebih dahulu'
        ]);
    }

    // HIT API
    $response = Http::get("https://nominatim.openstreetmap.org/reverse", [
        'lat' => $request->lat,
        'lon' => $request->lng,
        'format' => 'json',
        'addressdetails' => 1
    ]);

    $addr = $response->json()['address'] ?? [];

    $city = strtolower($addr['city'] ?? $addr['town'] ?? $addr['village'] ?? '');
    $county = strtolower($addr['county'] ?? '');

    // 🔥 FIX FLEXIBLE
    $isBogor = str_contains($city, 'bogor') || str_contains($county, 'bogor');

    if (!$isBogor) {
        return back()->withErrors([
            'alamat' => 'Lokasi kamu di luar Bogor'
        ]);
    }

    // CEK SINKRON
    if (
        ($request->kota === 'kota bogor' && !str_contains($city, 'bogor')) ||
        ($request->kota === 'kabupaten bogor' && !str_contains($county, 'bogor'))
    ) {
        return back()->withErrors([
            'alamat' => 'Lokasi tidak sesuai dengan pilihan wilayah'
        ]);
    }

    // SIMPAN USER
    $user = User::create([
        'nama' => $request->nama,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'kota' => $request->kota,
        'alamat' => $request->alamat,
    ]);

    Auth::login($user);
    return redirect()->route('dasboard')
        ->with('success', 'Akun berhasil dibuat!');
}

public function showLogin()
    {
        return view('login');
    }

public function login(Request $request)
{
    // 1. VALIDASI INPUT
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // 2. CEK LOGIN
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {

    $request->session()->regenerate();

    // AMBIL USER YANG LOGIN
    $user = Auth::user();

    // CEK STATUS AKUN
    if ($user && $user->status_akun === 'nonaktif') {

        Auth::logout();

        return back()->withErrors([
            'email' =>
            'Akun anda dinonaktifkan karena terlalu sering terlambat mengembalikan buku.'
        ]);
    }

    return redirect()->route('dasboard')
        ->with('success', 'Berhasil login!');
    }

    // 3. GAGAL LOGIN
    return back()->withErrors([
        'email' => 'Email atau password salah'
    ])->withInput();
}

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('dasboard');
    }

}
