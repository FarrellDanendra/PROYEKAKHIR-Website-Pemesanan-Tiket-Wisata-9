<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'name' => is_string($request->input('name')) ? trim($request->input('name')) : $request->input('name'),
            'email' => is_string($request->input('email')) ? strtolower(trim($request->input('email'))) : $request->input('email'),
            'no_telepon' => is_string($request->input('no_telepon')) ? trim($request->input('no_telepon')) : $request->input('no_telepon'),
            'alamat' => is_string($request->input('alamat')) ? trim($request->input('alamat')) : $request->input('alamat'),
        ]);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'regex:/^[\p{L}\s]+$/u',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (mb_strlen(trim((string) $value)) < 3) {
                        $fail('Nama lengkap minimal terdiri dari 3 karakter.');
                    }
                },
            ],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'regex:/^[a-z0-9._%+-]+@gmail\.com$/i',
                'unique:' . User::class,
            ],
            'no_telepon' => [
                'required',
                'string',
                'regex:/^(08|62)[0-9]{8,13}$/',
                'unique:' . User::class . ',no_telepon',
            ],
            'alamat' => [
                'required',
                'string',
                'max:500',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (trim((string) $value) === '') {
                        $fail('Kata sandi wajib diisi dan tidak boleh hanya berisi spasi.');
                    }
                },
            ],
            'password_confirmation' => [
                'required',
                'string',
                'same:password',
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi dan tidak boleh hanya berisi spasi.',
            'name.min' => 'Nama lengkap minimal terdiri dari 3 karakter.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'name.regex' => 'Nama lengkap hanya boleh berisi huruf dan spasi.',
            'email.required' => 'Alamat email wajib diisi dan tidak boleh hanya berisi spasi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.regex' => 'Email wajib menggunakan domain @gmail.com (contoh: nama@gmail.com).',
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain.',
            'no_telepon.required' => 'Nomor telepon atau WhatsApp wajib diisi.',
            'no_telepon.regex' => 'Nomor telepon hanya boleh berupa angka yang diawali 08 atau 62 dengan panjang 10 hingga 15 digit.',
            'no_telepon.unique' => 'Nomor telepon ini sudah terdaftar. Silakan gunakan nomor lain.',
            'alamat.required' => 'Alamat lengkap wajib diisi dan tidak boleh hanya berisi spasi.',
            'alamat.max' => 'Alamat lengkap maksimal 500 karakter.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama dengan kata sandi yang dimasukkan.',
            'password_confirmation.required' => 'Konfirmasi kata sandi wajib diisi.',
            'password_confirmation.same' => 'Konfirmasi kata sandi harus sama persis dengan kata sandi yang dimasukkan.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_telepon' => $validated['no_telepon'],
            'alamat' => $validated['alamat'],
            'password' => Hash::make($validated['password']),
            'role' => 'wisatawan',
        ]);

        $user->assignRole('wisatawan');

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
