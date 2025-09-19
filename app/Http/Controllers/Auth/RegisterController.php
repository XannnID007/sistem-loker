<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function showPelamarRegistrationForm()
    {
        return view('auth.register-pelamar');
    }

    public function showMitraRegistrationForm()
    {
        return view('auth.register-mitra');
    }

    public function register(Request $request)
    {
        try {
            // Log the request data for debugging
            \Log::info('Register request data:', $request->all());
            
            $request->validate([
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
                'role' => 'required|in:pelamar,mitra',
                
                // Pelamar specific fields
                'name' => 'required_if:role,pelamar|nullable|string|max:255',
                'phone' => 'nullable|string|max:20',
                'address' => 'nullable|string',
                'disability_type' => 'required_if:role,pelamar|nullable|string',
                'disability_description' => 'nullable|string',
                'skills' => 'nullable|array',
                'experience' => 'nullable|string',
                'education_level' => 'nullable|string',
                'education_field' => 'nullable|string',
                'education_institution' => 'nullable|string',
                'certificates' => 'nullable|string',
                'preferences' => 'nullable|string',
                
                // Mitra specific fields
                'company_name' => 'required_if:role,mitra|nullable|string|max:255',
                'npwp' => 'required_if:role,mitra|nullable|string|max:50',
                'business_field' => 'required_if:role,mitra|nullable|string|max:100',
                'company_address' => 'required_if:role,mitra|nullable|string',
                'company_description' => 'nullable|string',
                'contact_phone' => 'required_if:role,mitra|nullable|string|max:20',
                'contact_email' => 'required_if:role,mitra|nullable|email',
                'company_website' => 'nullable|url',
            ]);

            \Log::info('Validation passed successfully');

        $userData = [
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ];

        // Add role-specific basic data
        if ($request->role === 'pelamar') {
            $userData = array_merge($userData, [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
            ]);
        } else {
            $userData = array_merge($userData, [
                'name' => $request->company_name, // Use company name as user name
                'email' => $request->email,
            ]);
        }

        // Add role-specific data
        if ($request->role === 'mitra') {
            $userData = array_merge($userData, [
                'company_name' => $request->company_name,
                'npwp' => $request->npwp,
                'business_field' => $request->business_field,
                'company_address' => $request->company_address,
                'company_description' => $request->company_description,
                'contact_phone' => $request->contact_phone,
                'contact_email' => $request->contact_email,
                'company_website' => $request->company_website,
                'status' => 'active', // Mitra langsung aktif
            ]);
        } else {
            // Combine education fields into a single education string
            $education = '';
            if ($request->education_level) {
                $education .= $request->education_level;
            }
            if ($request->education_field) {
                $education .= ' - ' . $request->education_field;
            }
            if ($request->education_institution) {
                $education .= ' dari ' . $request->education_institution;
            }
            
            $userData = array_merge($userData, [
                'disability_type' => $request->disability_type,
                'disability_description' => $request->disability_description,
                'skills' => $request->skills,
                'experience' => $request->experience,
                'education' => $education,
                'certificates' => $request->certificates,
                'preferences' => $request->preferences,
                'status' => 'active', // Pelamar can use immediately
            ]);
        }

        \Log::info('User data prepared:', $userData);

        $user = User::create($userData);

        \Log::info('User created successfully with ID: ' . $user->id);

        // Auto login for pelamar, but not for mitra (needs approval)
        if ($request->role === 'pelamar') {
            Auth::login($user);
            return redirect()->route('home')->with('success', 'Registrasi berhasil! Selamat datang di Jembatan Karir.');
        } else {
            return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login untuk mengakses dashboard mitra.');
        }
        } catch (\Exception $e) {
            \Log::error('Registration error: ' . $e->getMessage());
            \Log::error('Registration error stack trace: ' . $e->getTraceAsString());
            return back()->withErrors(['error' => 'Terjadi kesalahan saat registrasi. Silakan coba lagi.'])->withInput();
        }
    }

    public function registerPelamar(Request $request)
    {
        try {
            \Log::info('Pelamar registration request data:', $request->all());
            
            $request->validate([
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
                'name' => 'required|string|max:255',
                'phone' => 'nullable|string|max:20',
                'address' => 'nullable|string',
                'disability_type' => 'nullable|string',
                'disability_description' => 'nullable|string',
                'skills' => 'nullable|array',
                'experience' => 'nullable|string',
                'education_level' => 'required|string',
                'education_field' => 'nullable|string',
                'education_institution' => 'nullable|string',
                'certificates' => 'nullable|string',
                'preferences' => 'nullable|string',
            ]);

            // Combine education fields into a single education string
            $education = '';
            if ($request->education_level) {
                $education .= $request->education_level;
            }
            if ($request->education_field) {
                $education .= ' - ' . $request->education_field;
            }
            if ($request->education_institution) {
                $education .= ' dari ' . $request->education_institution;
            }

            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'pelamar',
                'phone' => $request->phone,
                'address' => $request->address,
                'disability_type' => $request->disability_type,
                'disability_description' => $request->disability_description,
                'skills' => $request->skills,
                'experience' => $request->experience,
                'education' => $education,
                'certificates' => $request->certificates,
                'preferences' => $request->preferences,
                'status' => 'active',
            ];

            $user = User::create($userData);
            Auth::login($user);
            
            return redirect()->route('home')->with('success', 'Registrasi berhasil! Selamat datang di Jembatan Karir.');
        } catch (\Exception $e) {
            \Log::error('Pelamar registration error: ' . $e->getMessage());
            \Log::error('Pelamar registration error stack trace: ' . $e->getTraceAsString());
            return back()->withErrors(['error' => 'Terjadi kesalahan saat registrasi. Silakan coba lagi.'])->withInput();
        }
    }

    public function registerMitra(Request $request)
    {
        try {
            \Log::info('Mitra registration request data:', $request->all());
            
            $request->validate([
                'contact_email' => 'required|string|email|max:255|unique:users,email',
                'password' => 'required|string|min:8|confirmed',
                'company_name' => 'required|string|max:255',
                'contact_person' => 'required|string|max:255',
                'npwp' => 'required|string|max:50',
                'business_field' => 'required|string|max:100',
                'company_address' => 'required|string',
                'contact_phone' => 'required|string|max:20',
                'company_description' => 'nullable|string',
                'company_website' => 'nullable|url',
            ]);

            $userData = [
                'name' => $request->company_name, // Use company name as user name
                'email' => $request->contact_email,
                'password' => Hash::make($request->password),
                'role' => 'mitra',
                'company_name' => $request->company_name,
                'contact_person' => $request->contact_person,
                'npwp' => $request->npwp,
                'business_field' => $request->business_field,
                'company_address' => $request->company_address,
                'contact_phone' => $request->contact_phone,
                'contact_email' => $request->contact_email,
                'company_description' => $request->company_description,
                'company_website' => $request->company_website,
                'status' => 'active', // Mitra langsung aktif
            ];

            $user = User::create($userData);
            
            return redirect()->route('login.mitra')->with('success', 'Registrasi berhasil! Silakan login untuk mengakses dashboard mitra.');
        } catch (\Exception $e) {
            \Log::error('Mitra registration error: ' . $e->getMessage());
            \Log::error('Mitra registration error stack trace: ' . $e->getTraceAsString());
            return back()->withErrors(['error' => 'Terjadi kesalahan saat registrasi. Silakan coba lagi.'])->withInput();
        }
    }
} 