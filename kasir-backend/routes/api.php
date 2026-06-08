 <?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;


// TEST ROUTE
Route::get('/test', function () {
    return response()->json(['success' => true, 'message' => 'API WORKING']);
});


// Revenue data dengan parameter days - DIPERBAIKI
Route::get('/dashboard/revenue', function (Request $request) {
    try {
        $days = $request->query('days', 7); // Default 7 hari
        
        Log::info('Fetching revenue data for days: ' . $days);

        $revenueData = [];
        $today = now();
        
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i)->format('Y-m-d');
            
            // Hitung total revenue untuk hari tersebut
            $revenue = DB::table('transaksi')
                ->whereDate('tanggal_pembelian', $date)
                ->sum(DB::raw('COALESCE(CAST(total_harga AS DECIMAL(15,2)), 0)'));
                
            $revenueData[] = [
                'date' => $date,
                'revenue' => (float)$revenue,
                'day_name' => $today->copy()->subDays($i)->locale('id')->dayName,
                'day_short' => $today->copy()->subDays($i)->locale('id')->shortDayName
            ];
        }

        Log::info('Revenue data fetched:', ['data' => $revenueData]);

        return response()->json([
            'success' => true,
            'data' => $revenueData,
            'total_days' => $days
        ]);
    } catch (\Exception $e) {
        Log::error('Dashboard revenue error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengambil data revenue: ' . $e->getMessage()
        ], 500);
    }
});
// DASHBOARD ROUTES
Route::prefix('dashboard')->group(function () {
    // Stats dashboard
    Route::get('/stats', function () {
        try {
            $totalAdmins = DB::table('admin')->count();
            $totalKasir = DB::table('admin')->where('level', 'kasir')->count();
            $pendingKasir = DB::table('admin')->where('level', 'kasir')->where('status', 'pending')->count();
            $activeKasir = DB::table('admin')->where('level', 'kasir')->where('status', 'approved')->count();
            
            // Hitung total transaksi dan revenue dari tabel transaksi
            $totalTransactions = DB::table('transaksi')->count();
            $revenueToday = DB::table('transaksi')
                ->whereDate('tanggal_pembelian', today())
                ->sum(DB::raw('CAST(total_harga AS DECIMAL(15,2))'));
            
            $revenueWeek = DB::table('transaksi')
                ->whereBetween('tanggal_pembelian', [now()->startOfWeek(), now()->endOfWeek()])
                ->sum(DB::raw('CAST(total_harga AS DECIMAL(15,2))'));
                
            $revenueMonth = DB::table('transaksi')
                ->whereMonth('tanggal_pembelian', now()->month)
                ->whereYear('tanggal_pembelian', now()->year)
                ->sum(DB::raw('CAST(total_harga AS DECIMAL(15,2))'));

            // Hitung total produk dan kategori
            $totalProducts = DB::table('produks')->count();
            $totalCategories = DB::table('kategoris')->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'total_admins' => $totalAdmins,
                    'total_kasir' => $totalKasir,
                    'pending_kasir' => $pendingKasir,
                    'active_kasir' => $activeKasir,
                    'total_transactions' => $totalTransactions,
                    'total_products' => $totalProducts,
                    'total_categories' => $totalCategories,
                    'revenue_today' => (float)$revenueToday,
                    'revenue_week' => (float)$revenueWeek,
                    'revenue_month' => (float)$revenueMonth
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Dashboard stats error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data statistik'
            ], 500);
        }
    });

    // Revenue data
    Route::get('/revenue', function (Request $request) {
        try {
            $days = $request->query('days', 7);
            
            $revenueData = [];
            for ($i = $days - 1; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                $revenue = DB::table('transaksi')
                    ->whereDate('tanggal_pembelian', $date)
                    ->sum(DB::raw('CAST(total_harga AS DECIMAL(15,2))'));
                    
                $revenueData[] = [
                    'date' => $date,
                    'revenue' => (float)$revenue
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $revenueData
            ]);
        } catch (\Exception $e) {
            Log::error('Dashboard revenue error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data revenue'
            ], 500);
        }
    });

    // Recent transactions
    Route::get('/transactions/recent', function () {
        try {
            $transactions = DB::table('transaksi')
                ->leftJoin('admin', 'transaksi.fid_admin', '=', 'admin.id')
                ->leftJoin('produks', 'transaksi.fid_produk', '=', 'produks.id')
                ->select(
                    'transaksi.id_transaksi as id',
                    'transaksi.total_harga as total_amount',
                    'transaksi.tanggal_pembelian as created_at',
                    'admin.username as cashier_name',
                    'produks.nama_produk as product_name'
                )
                ->orderBy('transaksi.tanggal_pembelian', 'desc')
                ->limit(5)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $transactions
            ]);
        } catch (\Exception $e) {
            Log::error('Recent transactions error: ' . $e->getMessage());
            return response()->json([
                'success' => true,
                'data' => []
            ]);
        }
    });

    // Top products
    Route::get('/top-products', function () {
        try {
            $topProducts = DB::table('transaksi')
                ->join('produks', 'transaksi.fid_produk', '=', 'produks.id')
                ->select(
                    'produks.id as id',
                    'produks.nama_produk as name',
                    DB::raw('COUNT(transaksi.id_transaksi) as sales_count'),
                    DB::raw('SUM(CAST(transaksi.total_harga AS DECIMAL(15,2))) as total_revenue')
                )
                ->groupBy('produks.id', 'produks.nama_produk')
                ->orderBy('sales_count', 'desc')
                ->limit(5)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $topProducts
            ]);
        } catch (\Exception $e) {
            Log::error('Top products error: ' . $e->getMessage());
            return response()->json([
                'success' => true,
                'data' => []
            ]);
        }
    });
});

// AUTH ROUTES - MODIFIKASI UNTUK SUPPORT PHOTO
Route::post('/register', function (Request $request) {
    Log::info('=== REGISTER START ===');
    Log::info('Register request data:', [
        'username' => $request->username,
        'email' => $request->email,
        'level' => $request->level,
        'has_photo' => $request->hasFile('photo')
    ]);
    
    try {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:admin,email',
            'password' => 'required|string|min:6',
            'level' => 'required|in:super_admin,kasir',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' // TAMBAHKAN VALIDASI PHOTO
        ]);

        if ($validator->fails()) {
            Log::error('Validation failed:', ['errors' => $validator->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $existing = DB::table('admin')->where('email', $request->email)->first();
        if ($existing) {
            return response()->json(['success' => false, 'message' => 'Email sudah terdaftar'], 422);
        }

        // HANDLE PHOTO UPLOAD - TAMBAHKAN INI
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $filename = 'profile_' . time() . '_' . Str::slug($request->username) . '.' . $photo->getClientOriginalExtension();
            $photoPath = $photo->storeAs('admin-profiles', $filename, 'public');
            Log::info('Photo uploaded successfully:', ['path' => $photoPath]);
        }

        $userId = DB::table('admin')->insertGetId([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'level' => $request->level,
            'status' => $request->level === 'super_admin' ? 'approved' : 'pending',
            'gambar' => $photoPath, // SIMPAN PATH FOTO
            'login_attempts' => 0,
            'is_locked' => false,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        Log::info('User created ID: ' . $userId);

        // Ambil data user yang baru dibuat untuk response
        $newUser = DB::table('admin')->where('id', $userId)->first();

        // Buat URL foto untuk response
        $photoUrl = null;
        if (!empty($newUser->gambar)) {
            $photoUrl = url('storage/' . $newUser->gambar);
        }

        return response()->json([
            'success' => true,
            'message' => $request->level === 'super_admin' ? 'Admin berhasil dibuat' : 'Registrasi berhasil! Akun menunggu persetujuan admin.',
            'user_id' => $userId,
            'status' => $request->level === 'super_admin' ? 'approved' : 'pending',
            'data' => [ // TAMBAHKAN DATA USER
                'id' => $newUser->id,
                'username' => $newUser->username,
                'email' => $newUser->email,
                'level' => $newUser->level,
                'status' => $newUser->status,
                'photo_url' => $photoUrl
            ]
        ], 201);

    } catch (\Exception $e) {
        Log::error('REGISTER ERROR: ' . $e->getMessage());
        Log::error('REGISTER TRACE: ' . $e->getTraceAsString());
        return response()->json([
            'success' => false,
            'message' => 'Server error: ' . $e->getMessage()
        ], 500);
    }
});

Route::post('/login', function (Request $request) {
    try {
        Log::info('Login attempt:', $request->all());

        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
            'level' => 'required|string|in:super_admin,kasir'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = DB::table('admin')
                    ->where('email', $request->email)
                    ->where('level', $request->level)
                    ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Email tidak ditemukan untuk level tersebut'
            ], 401);
        }

        if ($user->status === 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Akun Anda menunggu persetujuan admin. Silakan tunggu konfirmasi.',
                'status' => 'pending'
            ], 423);
        }

        if ($user->status === 'rejected') {
            $rejectionReason = $user->rejection_reason ?: 'Akun Anda telah ditolak oleh admin.';
            return response()->json([
                'success' => false,
                'message' => $rejectionReason,
                'status' => 'rejected'
            ], 423);
        }

        $isLocked = $user->is_locked ?? false;

        if ($isLocked) {
            return response()->json([
                'success' => false,
                'message' => 'Akun diblokir karena terlalu banyak percobaan login gagal. Hubungi admin untuk membuka blokir.'
            ], 423);
        }

        if (!Hash::check($request->password, $user->password)) {
            $newAttempts = ($user->login_attempts ?? 0) + 1;
            
            DB::table('admin')
                ->where('id', $user->id)
                ->update([
                    'login_attempts' => $newAttempts,
                    'last_login_attempt' => now()
                ]);

            if ($newAttempts >= 3) {
                // Blokir akun secara permanen - hanya admin yang bisa buka
                DB::table('admin')
                    ->where('id', $user->id)
                    ->update([
                        'is_locked' => true,
                        'locked_until' => null // Tidak ada auto-unlock
                    ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Akun diblokir karena terlalu banyak percobaan login gagal. Hubungi admin untuk membuka blokir.'
                ], 423);
            }

            $remainingAttempts = 3 - $newAttempts;
            return response()->json([
                'success' => false,
                'message' => 'Password salah. Percobaan ' . $newAttempts . ' dari 3. Sisa percobaan: ' . $remainingAttempts
            ], 401);
        }

        DB::table('admin')
            ->where('id', $user->id)
            ->update([
                'login_attempts' => 0,
                'last_login_attempt' => null,
                'is_locked' => false,
                'locked_until' => null,
                'last_login' => now()
            ]);

        $token = 'token-' . $user->id . '-' . time();

        $photoUrl = null;
        if (!empty($user->gambar)) {
            if (strpos($user->gambar, 'http') === false) {
                $photoUrl = url('storage/' . $user->gambar);
            } else {
                $photoUrl = $user->gambar;
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil!',
            'user' => [
                'id' => $user->id,
                'name' => $user->username,
                'email' => $user->email,
                'level' => $user->level,
                'status' => $user->status,
                'photo_url' => $photoUrl,
                'username' => $user->username,
                'phone' => $user->phone,
                'bio' => $user->bio
            ],
            'token' => $token
        ]);

    } catch (\Exception $e) {
        Log::error('Login error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
        ], 500);
    }
});
// ===========================================
// REQUEST OTP UNTUK CHANGE PASSWORD
// ===========================================
// ===========================================
// REQUEST OTP UNTUK CHANGE PASSWORD - FIXED
// ===========================================
Route::post('/change-password/request-otp', function (Request $request) {
    try {
        Log::info('=== REQUEST OTP START ===');
        Log::info('Request data:', $request->all());

        // Validasi dasar
        $rules = [
            'email' => 'required|email|exists:admin,email',
            'level' => 'required|string|in:super_admin,kasir',
            'metode' => 'required|string|in:email,whatsapp'
        ];

        // Jika metode whatsapp, validasi phone juga
        if ($request->metode === 'whatsapp') {
            $rules['phone'] = 'required|string|min:10|max:15';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            Log::error('Validasi gagal:', ['errors' => $validator->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Cari user berdasarkan email
        $user = DB::table('admin')
                    ->where('email', $request->email)
                    ->where('level', $request->level)
                    ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        // Cek status user
        if ($user->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Akun Anda belum disetujui. Status: ' . $user->status
            ], 403);
        }

        // Generate OTP
        $otp = rand(100000, 999999);

        // Simpan OTP ke database
        DB::table('admin')
            ->where('id', $user->id)
            ->update([
                'otp' => $otp,
                'otp_expires_at' => now()->addMinutes(5),
                'updated_at' => now()
            ]);

        Log::info('OTP generated for user:', [
            'user_id' => $user->id,
            'otp' => $otp,
            'metode' => $request->metode
        ]);

        // Variabel untuk tracking pengiriman
        $emailSent = false;
        $waSent = false;

        // ===========================================
        // KIRIM BERDASARKAN METODE YANG DIPILIH
        // ===========================================
        
        if ($request->metode === 'email') {
            // KIRIM VIA EMAIL SAJA
            try {
                $emailData = [
                    'name' => $user->username,
                    'email' => $user->email,
                    'otp' => $otp,
                    'level' => $user->level
                ];
                
                Mail::send('emails.change-password-otp', $emailData, function ($message) use ($user) {
                    $message->to($user->email, $user->username)
                            ->subject('🔐 Kode OTP Perubahan Password');
                    $message->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
                });
                
                Log::info('✅ Email OTP terkirim ke: ' . $user->email);
                $emailSent = true;
                
            } catch (\Exception $e) {
                Log::error('❌ Gagal kirim email: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengirim email: ' . $e->getMessage()
                ], 500);
            }
            
        } else if ($request->metode === 'whatsapp') {
            // KIRIM VIA WHATSAPP SAJA (JANGAN KIRIM EMAIL)
            try {
                $phone = $request->phone;
                
                // Format nomor telepon
                $phone = preg_replace('/[^0-9]/', '', $phone);
                if (substr($phone, 0, 1) == '0') {
                    $phone = '62' . substr($phone, 1);
                } elseif (substr($phone, 0, 2) != '62') {
                    $phone = '62' . $phone;
                }
                
                $message = "🔐 *Kode OTP Perubahan Password*\n\n";
                $message .= "Halo *{$user->username}*,\n\n";
                $message .= "Kode OTP Anda: *{$otp}*\n";
                $message .= "Berlaku selama 5 menit.\n\n";
                $message .= "Jangan bagikan kode ini kepada siapapun!\n\n";
                $message .= "Terima kasih,\n";
                $message .= config('app.name');
                
                // Kirim via Fonnte
                $response = Http::withHeaders([
                    'Authorization' => env('FONNTE_API_KEY')
                ])->post('https://api.fonnte.com/send', [
                    'target' => $phone,
                    'message' => $message,
                    'countryCode' => '62',
                ]);
                
                if ($response->successful()) {
                    Log::info('✅ WhatsApp OTP terkirim ke: ' . $request->phone);
                    $waSent = true;
                } else {
                    Log::error('❌ Gagal kirim WhatsApp: ' . $response->body());
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal mengirim WhatsApp: ' . ($response->json()['reason'] ?? 'Unknown error')
                    ], 500);
                }
                
            } catch (\Exception $e) {
                Log::error('❌ WhatsApp exception: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengirim WhatsApp: ' . $e->getMessage()
                ], 500);
            }
        }

        // Siapkan response message
        $message = '✅ Kode OTP telah dikirim';
        if ($request->metode === 'email') {
            $message .= ' ke email Anda';
        } else {
            $message .= ' ke WhatsApp Anda';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => [
                'email' => $user->email,
                'level' => $user->level,
                'metode' => $request->metode,
                'otp_expires_in' => 5
            ]
        ]);

    } catch (\Exception $e) {
        Log::error('=== ERROR REQUEST OTP ===');
        Log::error('Message: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
        ], 500);
    }
});
// ===========================================
// CHANGE PASSWORD DENGAN OTP
// ===========================================
// ===========================================
// VERIFY OTP DAN CHANGE PASSWORD
// ===========================================
Route::post('/change-password', function (Request $request) {
    try {
        Log::info('=== CHANGE PASSWORD START ===');
        Log::info('Request data:', $request->all());

        // Validasi
        $rules = [
            'email' => 'required|email|exists:admin,email',
            'otp' => 'required|string|size:6',
            'new_password' => 'required|string|min:6|confirmed',
            'level' => 'required|string|in:super_admin,kasir',
            'metode' => 'required|string|in:email,whatsapp'
        ];

        // Jika metode whatsapp, validasi phone juga
        if ($request->metode === 'whatsapp') {
            $rules['phone'] = 'required|string|min:10|max:15';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Cari user berdasarkan email
        $user = DB::table('admin')
                    ->where('email', $request->email)
                    ->where('level', $request->level)
                    ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        // Validasi OTP
        if ($user->otp !== $request->otp) {
            return response()->json([
                'success' => false,
                'message' => 'Kode OTP tidak valid.',
                'code' => 'OTP_INVALID'
            ], 400);
        }

        // Cek apakah OTP expired
        if (now()->greaterThan($user->otp_expires_at)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode OTP sudah kadaluarsa. Silakan request ulang.',
                'code' => 'OTP_EXPIRED'
            ], 400);
        }

        // Update password
        DB::table('admin')
            ->where('id', $user->id)
            ->update([
                'password' => Hash::make($request->new_password),
                'otp' => null,
                'otp_expires_at' => null,
                'login_attempts' => 0,
                'updated_at' => now()
            ]);

        // Kirim notifikasi (opsional)
        try {
            Mail::send('emails.password-changed', [
                'name' => $user->username,
                'email' => $user->email,
                'time' => now()->format('d/m/Y H:i:s')
            ], function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('✅ Password Berhasil Diubah');
            });
        } catch (\Exception $e) {
            Log::error('Gagal kirim notifikasi: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => '✅ Password berhasil diubah! Silakan login dengan password baru.'
        ]);

    } catch (\Exception $e) {
        Log::error('=== CHANGE PASSWORD ERROR ===');
        Log::error($e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
        ], 500);
    }
});

Route::get('/test-email-final', function () {
    try {
        $email = 'aria.renaldi13@gmail.com';
        
        // Cek konfigurasi
        dd([
            'MAIL_MAILER' => env('MAIL_MAILER'),
            'MAIL_HOST' => env('MAIL_HOST'),
            'MAIL_PORT' => env('MAIL_PORT'),
            'MAIL_USERNAME' => env('MAIL_USERNAME'),
            'MAIL_ENCRYPTION' => env('MAIL_ENCRYPTION'),
            'MAIL_FROM_ADDRESS' => env('MAIL_FROM_ADDRESS')
        ]);
        
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()]);
    }
});

Route::prefix('admin')->group(function () {
    
    
    Route::get('/', function () {
        try {
            $admins = DB::table('admin')
                    ->select('id', 'username', 'email', 'level', 'status', 'is_locked', 'locked_until', 
                             'login_attempts', 'last_login', 'approved_by', 'approved_at', 'rejection_reason',
                             'created_at', 'updated_at', 'gambar', 'phone', 'bio')
                    ->orderBy('created_at', 'desc')
                    ->get();

            $adminsWithPhoto = $admins->map(function ($admin) {
                $photoUrl = null;
                if (!empty($admin->gambar)) {
                    if (strpos($admin->gambar, 'http') === false) {
                        $photoUrl = url('storage/' . $admin->gambar);
                    } else {
                        $photoUrl = $admin->gambar;
                    }
                }
                
                return [
                    'id' => $admin->id,
                    'username' => $admin->username,
                    'email' => $admin->email,
                    'level' => $admin->level,
                    'status' => $admin->status,
                    'is_locked' => $admin->is_locked,
                    'locked_until' => $admin->locked_until,
                    'login_attempts' => $admin->login_attempts,
                    'last_login' => $admin->last_login,
                    'approved_by' => $admin->approved_by,
                    'approved_at' => $admin->approved_at,
                    'rejection_reason' => $admin->rejection_reason,
                    'created_at' => $admin->created_at,
                    'updated_at' => $admin->updated_at,
                    'photo_url' => $photoUrl,
                    'phone' => $admin->phone,
                    'bio' => $admin->bio
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diambil',
                'data' => $adminsWithPhoto
            ]);
            
        } catch (\Exception $e) {
            Log::error('Get admin data error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    });

    // TAMBAHKAN route ini di dalam prefix admin (sebelum atau sesudah route lainnya):
Route::post('/auto-delete/process', function () {
    try {
        Log::info('=== AUTO DELETE PROCESS STARTED (30 MINUTES) ===');
        // Also write a dedicated auto-delete log file for easier tracing
        $autoDeleteLog = storage_path('logs/auto_delete.log');
        @file_put_contents($autoDeleteLog, "=== AUTO DELETE PROCESS STARTED (" . now()->toDateTimeString() . ") ===\n", FILE_APPEND);
        
        // Cari admin yang terkunci dan locked_until sudah lewat
        $blockedAdmins = DB::table('admin')
            ->where('is_locked', true)
            ->whereNotNull('locked_until')
            ->where('locked_until', '<=', now())
            ->get();

        Log::info('Found blocked admins for auto-delete:', [
            'count' => $blockedAdmins->count(),
            'time_threshold' => now()->format('Y-m-d H:i:s')
        ]);
        @file_put_contents($autoDeleteLog, "Found blocked admins: " . $blockedAdmins->count() . " at " . now()->toDateTimeString() . "\n", FILE_APPEND);

        $deletedCount = 0;
        $deletedAdmins = [];

        foreach ($blockedAdmins as $admin) {
            try {
                Log::info('Processing auto-delete for admin:', [
                    'id' => $admin->id,
                    'username' => $admin->username,
                    'email' => $admin->email,
                    'locked_until' => $admin->locked_until
                ]);
                @file_put_contents($autoDeleteLog, "Processing admin id=" . $admin->id . " username=" . $admin->username . " email=" . $admin->email . " locked_until=" . $admin->locked_until . "\n", FILE_APPEND);

                // Hapus foto profil jika ada
                if (!empty($admin->gambar) && strpos($admin->gambar, 'http') === false) {
                    Storage::disk('public')->delete($admin->gambar);
                    Log::info('Deleted admin photo:', ['path' => $admin->gambar]);
                }

                // Hapus admin dari database
                DB::table('admin')->where('id', $admin->id)->delete();
                
                $deletedCount++;
                $deletedAdmins[] = [
                    'id' => $admin->id,
                    'username' => $admin->username,
                    'email' => $admin->email,
                    'locked_until' => $admin->locked_until,
                    'deleted_at' => now()->format('Y-m-d H:i:s')
                ];

                Log::info('Successfully auto-deleted admin:', [
                    'id' => $admin->id,
                    'username' => $admin->username
                ]);
                @file_put_contents($autoDeleteLog, "Deleted admin id=" . $admin->id . " username=" . $admin->username . " email=" . $admin->email . " at " . now()->toDateTimeString() . "\n", FILE_APPEND);

            } catch (\Exception $e) {
                Log::error('Error auto-deleting admin ' . $admin->id . ': ' . $e->getMessage());
                @file_put_contents($autoDeleteLog, "ERROR deleting admin id=" . $admin->id . " - " . $e->getMessage() . "\n", FILE_APPEND);
            }
        }
        Log::info('=== AUTO DELETE PROCESS COMPLETED ===', [
            'total_deleted' => $deletedCount,
            'deleted_admins' => $deletedAdmins
        ]);
        @file_put_contents($autoDeleteLog, "=== AUTO DELETE PROCESS COMPLETED at " . now()->toDateTimeString() . " - total_deleted=" . $deletedCount . " ===\n", FILE_APPEND);

        return response()->json([
            'success' => true,
            'message' => $deletedCount > 0 ? 
                'Berhasil menghapus ' . $deletedCount . ' admin secara otomatis' : 
                'Tidak ada admin yang perlu dihapus',
            'data' => [
                'total_deleted' => $deletedCount,
                'deleted_admins' => $deletedAdmins
            ]
        ]);

    } catch (\Exception $e) {
        Log::error('Auto delete process error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Gagal proses auto delete: ' . $e->getMessage()
        ], 500);
    }
});

    Route::post('/', function (Request $request) {
        try {
            Log::info('Create admin request received', [
                'username' => $request->username,
                'email' => $request->email,
                'has_photo' => $request->hasFile('photo')
            ]);

            $validator = Validator::make($request->all(), [
                'username' => 'required|string|max:255',
                'email' => 'required|email|unique:admin,email',
                'password' => 'required|string|min:6',
                'level' => 'required|in:super_admin,kasir',
                'phone' => 'nullable|string|max:20',
                'bio' => 'nullable|string|max:500',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' // TAMBAHKAN INI
            ]);

            if ($validator->fails()) {
                Log::error('Validation failed', ['errors' => $validator->errors()]);
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $status = $request->level === 'super_admin' ? 'approved' : 'pending';

            // HANDLE PHOTO UPLOAD - TAMBAHKAN INI
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('admin-profiles', 'public');
                Log::info('Photo uploaded successfully', ['path' => $photoPath]);
            }

            $adminId = DB::table('admin')->insertGetId([
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'level' => $request->level,
                'status' => $status,
                'phone' => $request->phone, // TAMBAHKAN
                'bio' => $request->bio, // TAMBAHKAN
                'gambar' => $photoPath, // TAMBAHKAN
                'login_attempts' => 0,
                'is_locked' => false,
                'locked_until' => null,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            Log::info('Admin created successfully', ['id' => $adminId]);

            $admin = DB::table('admin')->where('id', $adminId)->first();

            $photoUrl = null;
            if (!empty($admin->gambar)) {
                $photoUrl = url('storage/' . $admin->gambar);
            }

            return response()->json([
                'success' => true,
                'message' => $status === 'approved' ? 'Super Admin berhasil dibuat' : 'Kasir berhasil dibuat - menunggu persetujuan',
                'data' => [
                    'id' => $admin->id,
                    'username' => $admin->username,
                    'email' => $admin->email,
                    'level' => $admin->level,
                    'status' => $admin->status,
                    'is_locked' => $admin->is_locked,
                    'login_attempts' => $admin->login_attempts,
                    'photo_url' => $photoUrl, // TAMBAHKAN
                    'phone' => $admin->phone, // TAMBAHKAN
                    'bio' => $admin->bio, // TAMBAHKAN
                    'created_at' => $admin->created_at,
                    'updated_at' => $admin->updated_at
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Create admin error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat admin: ' . $e->getMessage()
            ], 500);
        }
    });
// MODIFIKASI: Route untuk update admin dengan support photo
Route::put('/{id}', function (Request $request, $id) {
    try {
        Log::info('Update admin request received', [
            'id' => $id,
            'username' => $request->username,
            'email' => $request->email,
            'has_photo' => $request->hasFile('photo'),
            'has_password' => !empty($request->password)
        ]);

        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:admin,email,' . $id,
            'level' => 'required|in:super_admin,kasir',
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:500',
            'password' => 'nullable|string|min:6', // UBAH MENJADI nullable
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' // TAMBAHKAN INI
        ]);

        if ($validator->fails()) {
            Log::error('Validation failed', ['errors' => $validator->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $admin = DB::table('admin')->where('id', $id)->first();
        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Admin tidak ditemukan'
            ], 404);
        }

        $updateData = [
            'username' => $request->username,
            'email' => $request->email,
            'level' => $request->level,
            'phone' => $request->phone,
            'bio' => $request->bio,
            'updated_at' => now()
        ];

        // Handle password update if provided
        if ($request->password) {
            $updateData['password'] = Hash::make($request->password);
            Log::info('Password updated for admin:', ['id' => $id]);
        }

        // Handle photo upload if provided - TAMBAHKAN INI
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if (!empty($admin->gambar) && strpos($admin->gambar, 'http') === false) {
                Storage::disk('public')->delete($admin->gambar);
                Log::info('Old photo deleted:', ['path' => $admin->gambar]);
            }
            
            $photoPath = $request->file('photo')->store('admin-profiles', 'public');
            $updateData['gambar'] = $photoPath;
            Log::info('New photo uploaded:', ['path' => $photoPath]);
        }

        $affected = DB::table('admin')->where('id', $id)->update($updateData);

        if ($affected === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Admin tidak ditemukan'
            ], 404);
        }

        $updatedAdmin = DB::table('admin')->where('id', $id)->first();

        $photoUrl = null;
        if (!empty($updatedAdmin->gambar)) {
            if (strpos($updatedAdmin->gambar, 'http') === false) {
                $photoUrl = url('storage/' . $updatedAdmin->gambar);
            } else {
                $photoUrl = $updatedAdmin->gambar;
            }
        }

        Log::info('Admin updated successfully', ['id' => $id]);

        return response()->json([
            'success' => true,
            'message' => 'Admin berhasil diupdate',
            'data' => [
                'id' => $updatedAdmin->id,
                'username' => $updatedAdmin->username,
                'email' => $updatedAdmin->email,
                'level' => $updatedAdmin->level,
                'status' => $updatedAdmin->status,
                'is_locked' => $updatedAdmin->is_locked,
                'login_attempts' => $updatedAdmin->login_attempts,
                'last_login' => $updatedAdmin->last_login,
                'photo_url' => $photoUrl,
                'phone' => $updatedAdmin->phone,
                'bio' => $updatedAdmin->bio,
                'created_at' => $updatedAdmin->created_at,
                'updated_at' => $updatedAdmin->updated_at
            ]
        ]);
        
    } catch (\Exception $e) {
        Log::error('Update admin error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengupdate admin: ' . $e->getMessage()
        ], 500);
    }
});

    Route::delete('/{id}', function ($id) {
        try {
            $admin = DB::table('admin')->where('id', $id)->first();
            
            if (!$admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin tidak ditemukan'
                ], 404);
            }

            DB::table('admin')->where('id', $id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Admin berhasil dihapus'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Delete admin error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus admin: ' . $e->getMessage()
            ], 500);
        }
    });

// GANTI route deactivate yang ada dengan ini:
Route::put('/{id}/deactivate', function ($id) {
    try {
        $admin = DB::table('admin')->where('id', $id)->first();
        
        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Admin tidak ditemukan'
            ], 404);
        }

        // UBAH: set lock duration to 30 minutes before auto-delete runs
        $lockUntil = now()->addMinutes(30);
        DB::table('admin')->where('id', $id)->update([
            'is_locked' => true,
            'login_attempts' => 5,
            'locked_until' => $lockUntil, // 30 MINUTES UNTUK AUTO DELETE
            'updated_at' => now()
        ]);

        Log::info('Admin deactivated with 30-minute auto delete', [
            'id' => $id,
            'username' => $admin->username,
            'locked_until' => $lockUntil
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Admin berhasil dinonaktifkan (akan dihapus otomatis jika tidak diaktifkan dalam 30 menit)',
            'data' => [
                'locked_until' => $lockUntil->toDateTimeString()
            ]
        ]);
        
    } catch (\Exception $e) {
        Log::error('Deactivate admin error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Gagal menonaktifkan admin: ' . $e->getMessage()
        ], 500);
    }
});
    Route::put('/{id}/activate', function ($id) {
        try {
            $admin = DB::table('admin')->where('id', $id)->first();
            
            if (!$admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin tidak ditemukan'
                ], 404);
            }

            DB::table('admin')->where('id', $id)->update([
                'is_locked' => false,
                'login_attempts' => 0,
                'locked_until' => null,
                'updated_at' => now()
            ]);

            $updatedAdmin = DB::table('admin')->where('id', $id)->first();

            $photoUrl = null;
            if (!empty($updatedAdmin->gambar)) {
                if (strpos($updatedAdmin->gambar, 'http') === false) {
                    $photoUrl = url('storage/' . $updatedAdmin->gambar);
                } else {
                    $photoUrl = $updatedAdmin->gambar;
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Kasir berhasil diaktifkan',
                'data' => [
                    'is_locked' => false,
                    'locked_until' => null,
                    'photo_url' => $photoUrl
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Activate kasir error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengaktifkan kasir: ' . $e->getMessage()
            ], 500);
        }
    });

    Route::get('/{id}/lock-status', function ($id) {
        try {
            $admin = DB::table('admin')->where('id', $id)->first();
            
            if (!$admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin tidak ditemukan'
                ], 404);
            }

            $isLocked = $admin->is_locked && $admin->locked_until && now()->lessThan($admin->locked_until);
            $remainingTime = null;

            if ($isLocked) {
                $remainingTime = now()->diffInMinutes($admin->locked_until);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'is_locked' => $isLocked,
                    'locked_until' => $admin->locked_until,
                    'remaining_minutes' => $remainingTime
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Check lock status error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memeriksa status blokir: ' . $e->getMessage()
            ], 500);
        }
    });

    Route::put('/{id}/approve', function ($id) {
        try {
            $admin = DB::table('admin')->where('id', $id)->first();
            
            if (!$admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan'
                ], 404);
            }

            DB::table('admin')->where('id', $id)->update([
                'status' => 'approved',
                'approved_by' => 1,
                'approved_at' => now(),
                'updated_at' => now()
            ]);

            $updatedAdmin = DB::table('admin')->where('id', $id)->first();

            $photoUrl = null;
            if (!empty($updatedAdmin->gambar)) {
                if (strpos($updatedAdmin->gambar, 'http') === false) {
                    $photoUrl = url('storage/' . $updatedAdmin->gambar);
                } else {
                    $photoUrl = $updatedAdmin->gambar;
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'User berhasil disetujui',
                'data' => [
                    'id' => $updatedAdmin->id,
                    'username' => $updatedAdmin->username,
                    'email' => $updatedAdmin->email,
                    'level' => $updatedAdmin->level,
                    'status' => $updatedAdmin->status,
                    'photo_url' => $photoUrl
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Approve user error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyetujui user: ' . $e->getMessage()
            ], 500);
        }
    });

    Route::put('/{id}/reject', function (Request $request, $id) {
        try {
            $admin = DB::table('admin')->where('id', $id)->first();
            
            if (!$admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan'
                ], 404);
            }

            DB::table('admin')->where('id', $id)->update([
                'status' => 'rejected',
                'rejection_reason' => $request->reason,
                'approved_by' => 1,
                'updated_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'User berhasil ditolak'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Reject user error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menolak user: ' . $e->getMessage()
            ], 500);
        }
    });

    Route::get('/pending/list', function () {
        try {
            $pendingAdmins = DB::table('admin')
                    ->where('status', 'pending')
                    ->select('id', 'username', 'email', 'level', 'created_at', 'gambar')
                    ->orderBy('created_at', 'desc')
                    ->get();

            $pendingAdminsWithPhoto = $pendingAdmins->map(function ($admin) {
                $photoUrl = null;
                if (!empty($admin->gambar)) {
                    if (strpos($admin->gambar, 'http') === false) {
                        $photoUrl = url('storage/' . $admin->gambar);
                    } else {
                        $photoUrl = $admin->gambar;
                    }
                }
                
                return [
                    'id' => $admin->id,
                    'username' => $admin->username,
                    'email' => $admin->email,
                    'level' => $admin->level,
                    'created_at' => $admin->created_at,
                    'photo_url' => $photoUrl
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Data pending berhasil diambil',
                'data' => $pendingAdminsWithPhoto
            ]);
            
        } catch (\Exception $e) {
            Log::error('Get pending admin error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pending: ' . $e->getMessage()
            ], 500);
        }
    });
});

// PROFILE ROUTES
Route::prefix('profile')->group(function () {
    
    Route::get('/', function (Request $request) {
        try {
            $email = $request->query('email');
            if (!$email) {
                return response()->json(['success' => false, 'message' => 'Email required'], 400);
            }

            $user = DB::table('admin')->where('email', $email)->first();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'User tidak ditemukan'], 404);
            }

            $photoUrl = null;
            if (!empty($user->gambar)) {
                if (strpos($user->gambar, 'http') === false) {
                    $photoUrl = url('storage/' . $user->gambar);
                } else {
                    $photoUrl = $user->gambar;
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $user->id,
                    'name' => $user->username,
                    'username' => $user->username,
                    'email' => $user->email,
                    'phone' => $user->phone ?? '',
                    'bio' => $user->bio ?? '',
                    'photo_url' => $photoUrl,
                    'level' => $user->level,
                    'status' => $user->status,
                    'created_at' => $user->created_at,
                    'last_login' => $user->last_login
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Get profile error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal mengambil profile'], 500);
        }
    });

    Route::put('/', function (Request $request) {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'name' => 'required|string|max:255',
                'username' => 'required|string|max:255',
                'phone' => 'nullable|string|max:20',
                'bio' => 'nullable|string|max:500'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = DB::table('admin')->where('email', $request->email)->first();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'User tidak ditemukan'], 404);
            }

            $existingUsername = DB::table('admin')
                                ->where('username', $request->username)
                                ->where('email', '!=', $request->email)
                                ->first();
            if ($existingUsername) {
                return response()->json(['success' => false, 'message' => 'Username sudah digunakan'], 422);
            }

            DB::table('admin')
                ->where('email', $request->email)
                ->update([
                    'username' => $request->username,
                    'phone' => $request->phone,
                    'bio' => $request->bio,
                    'updated_at' => now()
                ]);

            $updatedUser = DB::table('admin')->where('email', $request->email)->first();

            $photoUrl = null;
            if (!empty($updatedUser->gambar)) {
                if (strpos($updatedUser->gambar, 'http') === false) {
                    $photoUrl = url('storage/' . $updatedUser->gambar);
                } else {
                    $photoUrl = $updatedUser->gambar;
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Profile berhasil diperbarui',
                'data' => [
                    'id' => $updatedUser->id,
                    'name' => $updatedUser->username,
                    'username' => $updatedUser->username,
                    'email' => $updatedUser->email,
                    'phone' => $updatedUser->phone ?? '',
                    'bio' => $updatedUser->bio ?? '',
                    'photo_url' => $photoUrl
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Update profile error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal update profile'], 500);
        }
    });

    Route::post('/photo', function (Request $request) {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = DB::table('admin')->where('email', $request->email)->first();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'User tidak ditemukan'], 404);
            }

            // Simpan foto baru
            $photoPath = $request->file('photo')->store('profiles', 'public');

            // Hapus foto lama jika ada
            if (!empty($user->gambar) && strpos($user->gambar, 'http') === false) {
                Storage::disk('public')->delete($user->gambar);
            }

            DB::table('admin')
                ->where('email', $request->email)
                ->update([
                    'gambar' => $photoPath,
                    'updated_at' => now()
                ]);

            $photoUrl = url('storage/' . $photoPath);

            return response()->json([
                'success' => true,
                'message' => 'Foto profil berhasil diupload',
                'data' => [
                    'photo_url' => $photoUrl
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Upload photo error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal upload foto'], 500);
        }
    });

    Route::delete('/photo', function (Request $request) {
        try {
            $email = $request->query('email');
            if (!$email) {
                return response()->json(['success' => false, 'message' => 'Email required'], 400);
            }

            $user = DB::table('admin')->where('email', $email)->first();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'User tidak ditemukan'], 404);
            }

            if (!empty($user->gambar)) {
                // Hapus file dari storage
                if (strpos($user->gambar, 'http') === false) {
                    Storage::disk('public')->delete($user->gambar);
                }
                
                DB::table('admin')
                    ->where('email', $email)
                    ->update([
                        'gambar' => null,
                        'updated_at' => now()
                    ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Foto profil berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            Log::error('Delete photo error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal hapus foto'], 500);
        }
    });
});

Route::prefix('categories')->group(function () {
    
    Route::get('/', function () {
        try {
            $categories = DB::table('kategoris')
                          ->select('id', 'kategori as name', 'gambar as image')
                          ->orderBy('kategori', 'asc')
                          ->get();

            // Process photo URLs and count products per category
            $categoriesWithStats = $categories->map(function ($category) {
                $photoUrl = null;
                if (!empty($category->image)) {
                    if (strpos($category->image, 'http') === false) {
                        $photoUrl = url('storage/' . $category->image);
                    } else {
                        $photoUrl = $category->image;
                    }
                }
                
                // Count products in this category
                $productCount = DB::table('produk')
                    ->where('fid_kategori', $category->id)
                    ->count();
                
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'image' => $category->image,
                    'photo_url' => $photoUrl,
                    'product_count' => $productCount,
                    'is_popular' => $productCount > 5
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $categoriesWithStats
            ]);
            
        } catch (\Exception $e) {
            Log::error('Get categories error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data kategori'
            ], 500);
        }
    });

Route::post('/', function (Request $request) {
    try {
        Log::info('Create category request:', [
            'name' => $request->name,
            'has_image' => $request->hasFile('image')
        ]);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check for duplicate category name
        $existingCategory = DB::table('kategori')
            ->where('kategori', $request->name)
            ->first();

        if ($existingCategory) {
            return response()->json([
                'success' => false,
                'message' => 'Nama kategori sudah ada'
            ], 422);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = 'category_' . time() . '_' . Str::slug($request->name) . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('categories', $filename, 'public');
            Log::info('Category image uploaded:', ['path' => $imagePath]);
        }

        // HANYA INSERT KOLOM YANG ADA - HAPUS created_at dan updated_at
        $categoryId = DB::table('kategori')->insertGetId([
            'kategori' => $request->name,
            'gambar' => $imagePath
            // HAPUS: 'created_at' => now(), 'updated_at' => now()
        ]);

        $category = DB::table('kategori')->where('id', $categoryId)->first();

        // Process photo URL
        $photoUrl = null;
        if (!empty($category->gambar)) {
            $photoUrl = url('storage/' . $category->gambar);
        }

        // Count products
        $productCount = DB::table('produk')
            ->where('fid_kategori', $categoryId)
            ->count();

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dibuat',
            'data' => [
                'id' => $category->id,
                'name' => $category->kategori,
                'image' => $category->gambar,
                'photo_url' => $photoUrl,
                'product_count' => $productCount,
                'is_popular' => $productCount > 5
            ]
        ]);
        
    } catch (\Exception $e) {
        Log::error('Create category error: ' . $e->getMessage());
        Log::error('Create category trace: ' . $e->getTraceAsString());
        return response()->json([
            'success' => false,
            'message' => 'Gagal membuat kategori: ' . $e->getMessage()
        ], 500);
    }
});

Route::put('/{id}', function (Request $request, $id) {
    try {
        Log::info('Update category request:', [
            'id' => $id,
            'name' => $request->name,
            'has_image' => $request->hasFile('image')
        ]);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:kategori,kategori,' . $id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $category = DB::table('kategori')->where('id', $id)->first();
        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        $updateData = [
            'kategori' => $request->name
            // HAPUS: 'updated_at' => now()
        ];

        // Update image if provided
        if ($request->hasFile('image')) {
            // Delete old image
            if (!empty($category->gambar)) {
                Storage::disk('public')->delete($category->gambar);
                Log::info('Old category image deleted:', ['path' => $category->gambar]);
            }
            
            $image = $request->file('image');
            $filename = 'category_' . time() . '_' . Str::slug($request->name) . '.' . $image->getClientOriginalExtension();
            $updateData['gambar'] = $image->storeAs('categories', $filename, 'public');
            Log::info('New category image uploaded:', ['path' => $updateData['gambar']]);
        }

        DB::table('kategori')->where('id', $id)->update($updateData);

        $updatedCategory = DB::table('kategori')->where('id', $id)->first();

        // Process photo URL
        $photoUrl = null;
        if (!empty($updatedCategory->gambar)) {
            $photoUrl = url('storage/' . $updatedCategory->gambar);
        }

        // Count products
        $productCount = DB::table('produk')
            ->where('fid_kategori', $id)
            ->count();

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil diupdate',
            'data' => [
                'id' => $updatedCategory->id,
                'name' => $updatedCategory->kategori,
                'image' => $updatedCategory->gambar,
                'photo_url' => $photoUrl,
                'product_count' => $productCount,
                'is_popular' => $productCount > 5
            ]
        ]);
        
    } catch (\Exception $e) {
        Log::error('Update category error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengupdate kategori: ' . $e->getMessage()
        ], 500);
    }
});
    Route::delete('/{id}', function ($id) {
        try {
            $category = DB::table('kategori')->where('id', $id)->first();
            
            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori tidak ditemukan'
                ], 404);
            }

            // Check if category has products
            $hasProducts = DB::table('produk')->where('fid_kategori', $id)->exists();
            if ($hasProducts) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghapus kategori yang memiliki produk'
                ], 422);
            }

            // Delete category image
            if (!empty($category->gambar)) {
                Storage::disk('public')->delete($category->gambar);
            }

            DB::table('kategori')->where('id', $id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil dihapus'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Delete category error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus kategori: ' . $e->getMessage()
            ], 500);
        }
    });

    // Get category by ID
    Route::get('/{id}', function ($id) {
        try {
            $category = DB::table('kategori')->where('id', $id)->first();
            
            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori tidak ditemukan'
                ], 404);
            }

            $photoUrl = null;
            if (!empty($category->gambar)) {
                if (strpos($category->gambar, 'http') === false) {
                    $photoUrl = url('storage/' . $category->gambar);
                } else {
                    $photoUrl = $category->gambar;
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $category->id,
                    'name' => $category->kategori,
                    'image' => $category->gambar,
                    'photo_url' => $photoUrl
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Get category detail error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail kategori'
            ], 500);
        }
    });
});
// PRODUCT ROUTES - SESUAI TABEL 'produk'
Route::prefix('products')->group(function () {
    
    Route::get('/', function (Request $request) {
        try {
            $query = DB::table('produk')
                      ->leftJoin('kategori', 'produk.fid_kategori', '=', 'kategori.id')
                      ->select(
                          'produk.id_produk as id',
                          'produk.nama_produk as name',
                          'produk.deskripsi as description',
                          'produk.harga_jual as price',
                          'produk.stok as stock',
                          'produk.modal as cost_price',
                          'produk.keuntungan as profit',
                          'produk.fid_kategori as category_id',
                          'produk.gambar as image',
                          'produk.ketersediaan as availability',
                          'produk.estimasi as estimate',
                          'kategori.kategori as category_name'
                      );

            // Filter by category
            if ($request->has('category_id') && $request->category_id) {
                $query->where('produk.fid_kategori', $request->category_id);
            }

            // Search by name
            if ($request->has('search') && $request->search) {
                $query->where('produk.nama_produk', 'like', '%' . $request->search . '%');
            }

            // Filter by availability
            if ($request->has('availability') && $request->availability) {
                $query->where('produk.ketersediaan', $request->availability);
            }

            $products = $query->orderBy('produk.nama_produk', 'asc')->get();

            // Process photo URLs and convert prices to float
            $productsWithPhoto = $products->map(function ($product) {
                $photoUrl = null;
                if (!empty($product->image)) {
                    if (strpos($product->image, 'http') === false) {
                        $photoUrl = url('storage/' . $product->image);
                    } else {
                        $photoUrl = $product->image;
                    }
                }
                
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'price' => $product->price ? (float)$product->price : 0,
                    'stock' => $product->stock,
                    'cost_price' => $product->cost_price ? (float)$product->cost_price : 0,
                    'profit' => $product->profit ? (float)$product->profit : 0,
                    'category_id' => $product->category_id,
                    'category_name' => $product->category_name,
                    'image' => $product->image,
                    'photo_url' => $photoUrl,
                    'availability' => $product->availability,
                    'estimate' => $product->estimate
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $productsWithPhoto
            ]);
            
        } catch (\Exception $e) {
            Log::error('Get products error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data produk'
            ], 500);
        }
    });

    Route::post('/', function (Request $request) {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:255',
                'price' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'cost_price' => 'required|numeric|min:0',
                'category_id' => 'required|exists:kategori,id',
                'availability' => 'required|in:tersedia,tidaktersedia',
                'estimate' => 'nullable|in:langsung_ambil,7_hari_kerja',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Calculate profit
            $profit = $request->price - $request->cost_price;

            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products', 'public');
            }

            $productId = DB::table('produk')->insertGetId([
                'nama_produk' => $request->name,
                'deskripsi' => $request->description,
                'harga_jual' => $request->price,
                'stok' => $request->stock,
                'modal' => $request->cost_price,
                'keuntungan' => $profit,
                'fid_kategori' => $request->category_id,
                'gambar' => $imagePath,
                'ketersediaan' => $request->availability,
                'estimasi' => $request->estimate
            ]);

            $product = DB::table('produk')
                        ->leftJoin('kategori', 'produk.fid_kategori', '=', 'kategori.id')
                        ->select(
                            'produk.id_produk as id',
                            'produk.nama_produk as name',
                            'produk.deskripsi as description',
                            'produk.harga_jual as price',
                            'produk.stok as stock',
                            'produk.modal as cost_price',
                            'produk.keuntungan as profit',
                            'produk.fid_kategori as category_id',
                            'produk.gambar as image',
                            'produk.ketersediaan as availability',
                            'produk.estimasi as estimate',
                            'kategori.kategori as category_name'
                        )
                        ->where('produk.id_produk', $productId)
                        ->first();

            // Process photo URL
            $photoUrl = null;
            if (!empty($product->image)) {
                $photoUrl = url('storage/' . $product->image);
            }

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil dibuat',
                'data' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'price' => (float)$product->price,
                    'stock' => $product->stock,
                    'cost_price' => (float)$product->cost_price,
                    'profit' => (float)$product->profit,
                    'category_id' => $product->category_id,
                    'category_name' => $product->category_name,
                    'image' => $product->image,
                    'photo_url' => $photoUrl,
                    'availability' => $product->availability,
                    'estimate' => $product->estimate
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Create product error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat produk: ' . $e->getMessage()
            ], 500);
        }
    });

    Route::put('/{id}', function (Request $request, $id) {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:255',
                'price' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'cost_price' => 'required|numeric|min:0',
                'category_id' => 'required|exists:kategori,id',
                'availability' => 'required|in:tersedia,tidaktersedia',
                'estimate' => 'nullable|in:langsung_ambil,7_hari_kerja',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $product = DB::table('produk')->where('id_produk', $id)->first();
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan'
                ], 404);
            }

            // Calculate profit
            $profit = $request->price - $request->cost_price;

            $updateData = [
                'nama_produk' => $request->name,
                'deskripsi' => $request->description,
                'harga_jual' => $request->price,
                'stok' => $request->stock,
                'modal' => $request->cost_price,
                'keuntungan' => $profit,
                'fid_kategori' => $request->category_id,
                'ketersediaan' => $request->availability,
                'estimasi' => $request->estimate
            ];

            // Update image if provided
            if ($request->hasFile('image')) {
                // Delete old image
                if (!empty($product->gambar)) {
                    Storage::disk('public')->delete($product->gambar);
                }
                
                $updateData['gambar'] = $request->file('image')->store('products', 'public');
            }

            DB::table('produk')->where('id_produk', $id)->update($updateData);

            $updatedProduct = DB::table('produk')
                              ->leftJoin('kategori', 'produk.fid_kategori', '=', 'kategori.id')
                              ->select(
                                  'produk.id_produk as id',
                                  'produk.nama_produk as name',
                                  'produk.deskripsi as description',
                                  'produk.harga_jual as price',
                                  'produk.stok as stock',
                                  'produk.modal as cost_price',
                                  'produk.keuntungan as profit',
                                  'produk.fid_kategori as category_id',
                                  'produk.gambar as image',
                                  'produk.ketersediaan as availability',
                                  'produk.estimasi as estimate',
                                  'kategori.kategori as category_name'
                              )
                              ->where('produk.id_produk', $id)
                              ->first();

            // Process photo URL
            $photoUrl = null;
            if (!empty($updatedProduct->image)) {
                $photoUrl = url('storage/' . $updatedProduct->image);
            }

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil diupdate',
                'data' => [
                    'id' => $updatedProduct->id,
                    'name' => $updatedProduct->name,
                    'description' => $updatedProduct->description,
                    'price' => (float)$updatedProduct->price,
                    'stock' => $updatedProduct->stock,
                    'cost_price' => (float)$updatedProduct->cost_price,
                    'profit' => (float)$updatedProduct->profit,
                    'category_id' => $updatedProduct->category_id,
                    'category_name' => $updatedProduct->category_name,
                    'image' => $updatedProduct->image,
                    'photo_url' => $photoUrl,
                    'availability' => $updatedProduct->availability,
                    'estimate' => $updatedProduct->estimate
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Update product error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate produk: ' . $e->getMessage()
            ], 500);
        }
    });

    Route::delete('/{id}', function ($id) {
        DB::beginTransaction();
        try {
            $product = DB::table('produk')->where('id_produk', $id)->first();

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan'
                ], 404);
            }

            // Delete associated barcodes first
            DB::table('barcodes')->where('product_id', $id)->delete();
            Log::info('Deleted associated barcodes for product:', ['product_id' => $id]);

            // Delete associated transactions (if any)
            DB::table('transaksi')->where('fid_produk', $id)->delete();
            Log::info('Deleted associated transactions for product:', ['product_id' => $id]);

            // Delete product image
            if (!empty($product->gambar)) {
                Storage::disk('public')->delete($product->gambar);
            }

            // Finally delete the product
            DB::table('produk')->where('id_produk', $id)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Delete product error: ' . $e->getMessage());
            Log::error('Error details: ' . $e->getTraceAsString());

            // Check if it's a foreign key constraint error
            if (strpos($e->getMessage(), 'foreign key constraint') !== false ||
                strpos($e->getMessage(), 'constraint') !== false) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak dapat dihapus karena masih memiliki data terkait. Silakan hubungi administrator.'
                ], 422);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus produk: ' . $e->getMessage()
            ], 500);
        }
    });

    // Get product by ID
    Route::get('/{id}', function ($id) {
        try {
            $product = DB::table('produk')
                      ->leftJoin('kategori', 'produk.fid_kategori', '=', 'kategori.id')
                      ->select(
                          'produk.id_produk as id',
                          'produk.nama_produk as name',
                          'produk.deskripsi as description',
                          'produk.harga_jual as price',
                          'produk.stok as stock',
                          'produk.modal as cost_price',
                          'produk.keuntungan as profit',
                          'produk.fid_kategori as category_id',
                          'produk.gambar as image',
                          'produk.ketersediaan as availability',
                          'produk.estimasi as estimate',
                          'kategori.kategori as category_name'
                      )
                      ->where('produk.id_produk', $id)
                      ->first();

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan'
                ], 404);
            }

            $photoUrl = null;
            if (!empty($product->image)) {
                if (strpos($product->image, 'http') === false) {
                    $photoUrl = url('storage/' . $product->image);
                } else {
                    $photoUrl = $product->image;
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'price' => (float)$product->price,
                    'stock' => $product->stock,
                    'cost_price' => (float)$product->cost_price,
                    'profit' => (float)$product->profit,
                    'category_id' => $product->category_id,
                    'category_name' => $product->category_name,
                    'image' => $product->image,
                    'photo_url' => $photoUrl,
                    'availability' => $product->availability,
                    'estimate' => $product->estimate
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Get product detail error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail produk'
            ], 500);
        }
    });

    // Update stock only
    Route::put('/{id}/stock', function (Request $request, $id) {
        try {
            $validator = Validator::make($request->all(), [
                'stock' => 'required|integer|min:0'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $product = DB::table('produk')->where('id_produk', $id)->first();
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan'
                ], 404);
            }

            DB::table('produk')
                ->where('id_produk', $id)
                ->update([
                    'stok' => $request->stock
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Stok produk berhasil diupdate'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Update product stock error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate stok produk: ' . $e->getMessage()
            ], 500);
        }
    });
});



// TRANSACTION ROUTES - SESUAI TABEL 'transaksi'
Route::prefix('transactions')->group(function () {
    
   Route::get('/', function (Request $request) {
    try {
        $query = DB::table('transaksi')
                  ->leftJoin('admin', 'transaksi.fid_admin', '=', 'admin.id')
                  ->leftJoin('produk', 'transaksi.fid_produk', '=', 'produk.id_produk')
                  ->select(
                      'transaksi.id_transaksi as id',
                      'transaksi.tanggal_pembelian as transaction_date',
                      'transaksi.total_harga as total_amount',
                      'transaksi.detail as description',
                      'transaksi.total_keuntungan as total_profit',
                      // TAMBAHKAN FIELD INI UNTUK FILTERING KASIR
                      'admin.username as cashier_name',
                      'admin.id as cashier_id',
                      'admin.id as user_id',           // Alias untuk compatibility
                      'admin.id as created_by',        // Alias untuk compatibility
                      'produk.nama_produk as product_name',
                      'produk.harga_jual as product_price',
                      'produk.modal as product_cost',  // TAMBAHKAN INI
                      'produk.gambar as product_photo_url' // TAMBAHKAN INI
                  );

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('transaksi.tanggal_pembelian', [
                $request->start_date,
                $request->end_date
            ]);
        }

        // Filter by cashier - TAMBAHKAN INI UNTUK SUPPORT FILTER KASIR
        if ($request->has('cashier_id') && $request->cashier_id) {
            $query->where('transaksi.fid_admin', $request->cashier_id);
        }

        $transactions = $query->orderBy('transaksi.tanggal_pembelian', 'desc')
                            ->get();

        // Convert prices to float dan process photo URLs
        $transactions = $transactions->map(function ($transaction) {
            $photoUrl = null;
            if (!empty($transaction->product_photo_url)) {
                if (strpos($transaction->product_photo_url, 'http') === false) {
                    $photoUrl = url('storage/' . $transaction->product_photo_url);
                } else {
                    $photoUrl = $transaction->product_photo_url;
                }
            }
            
            return [
                'id' => $transaction->id,
                'transaction_date' => $transaction->transaction_date,
                'total_amount' => $transaction->total_amount ? (float)$transaction->total_amount : 0,
                'description' => $transaction->description,
                'total_profit' => $transaction->total_profit ? (float)$transaction->total_profit : 0,
                // PASTIKAN SEMUA FIELD INI ADA DI RESPONSE
                'cashier_name' => $transaction->cashier_name,
                'cashier_id' => $transaction->cashier_id,
                'user_id' => $transaction->user_id,
                'created_by' => $transaction->created_by,
                'product_name' => $transaction->product_name,
                'product_price' => (float)$transaction->product_price,
                'product_cost' => $transaction->product_cost ? (float)$transaction->product_cost : 0,
                'product_photo_url' => $photoUrl
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $transactions
        ]);
        
    } catch (\Exception $e) {
        Log::error('Get transactions error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengambil data transaksi: ' . $e->getMessage()
        ], 500);
    }
});

// Endpoint khusus untuk transaksi kasir tertentu
Route::get('/cashier/{cashierId}', function ($cashierId) {
    try {
        $query = DB::table('transaksi')
                  ->leftJoin('admin', 'transaksi.fid_admin', '=', 'admin.id')
                  ->leftJoin('produk', 'transaksi.fid_produk', '=', 'produk.id_produk')
                  ->select(
                      'transaksi.id_transaksi as id',
                      'transaksi.tanggal_pembelian as transaction_date',
                      'transaksi.total_harga as total_amount',
                      'transaksi.detail as description',
                      'transaksi.total_keuntungan as total_profit',
                      'admin.username as cashier_name',
                      'admin.id as cashier_id',
                      'admin.id as user_id',
                      'admin.id as created_by',
                      'produk.nama_produk as product_name',
                      'produk.harga_jual as product_price',
                      'produk.modal as product_cost',
                      'produk.gambar as product_photo_url'
                  )
                  ->where('transaksi.fid_admin', $cashierId);

        $transactions = $query->orderBy('transaksi.tanggal_pembelian', 'desc')
                            ->get();

        // Process data sama seperti di atas
        $transactions = $transactions->map(function ($transaction) {
            $photoUrl = null;
            if (!empty($transaction->product_photo_url)) {
                if (strpos($transaction->product_photo_url, 'http') === false) {
                    $photoUrl = url('storage/' . $transaction->product_photo_url);
                } else {
                    $photoUrl = $transaction->product_photo_url;
                }
            }
            
            return [
                'id' => $transaction->id,
                'transaction_date' => $transaction->transaction_date,
                'total_amount' => $transaction->total_amount ? (float)$transaction->total_amount : 0,
                'description' => $transaction->description,
                'total_profit' => $transaction->total_profit ? (float)$transaction->total_profit : 0,
                'cashier_name' => $transaction->cashier_name,
                'cashier_id' => $transaction->cashier_id,
                'user_id' => $transaction->user_id,
                'created_by' => $transaction->created_by,
                'product_name' => $transaction->product_name,
                'product_price' => (float)$transaction->product_price,
                'product_cost' => $transaction->product_cost ? (float)$transaction->product_cost : 0,
                'product_photo_url' => $photoUrl
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $transactions,
            'total' => $transactions->count()
        ]);
        
    } catch (\Exception $e) {
        Log::error('Get cashier transactions error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengambil data transaksi kasir: ' . $e->getMessage()
        ], 500);
    }
});

    Route::post('/', function (Request $request) {
        try {
            Log::info('Create transaction request:', $request->all());

            $validator = Validator::make($request->all(), [
                'cashier_id' => 'required|exists:admin,id',
                'product_id' => 'required|exists:produk,id_produk',
                'quantity' => 'required|integer|min:1',
                'total_amount' => 'required|numeric|min:0',
                'description' => 'nullable|string|max:255'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            DB::beginTransaction();

            try {
                // Get product details
                $product = DB::table('produk')->where('id_produk', $request->product_id)->first();
                if (!$product) {
                    throw new \Exception('Produk tidak ditemukan');
                }

                // Check stock
                if ($product->stok < $request->quantity) {
                    throw new \Exception('Stok produk tidak cukup. Stok tersedia: ' . $product->stok);
                }

                // Calculate profit
                $cost = (float)$product->modal * $request->quantity;
                $revenue = (float)$request->total_amount;
                $profit = $revenue - $cost;
// Di semua endpoint create transaction, tambahkan:
$transactionId = DB::table('transaksi')->insertGetId([
    'tanggal_pembelian' => now()->format('Y-m-d'), // Tetap simpan tanggal
    'total_harga' => $request->total_amount,
    'fid_admin' => $request->cashier_id,
    'fid_produk' => $request->product_id,
    'detail' => $request->description,
    'total_keuntungan' => $profit,
    'created_at' => now(), // TIMESTAMP LENGKAP
    'updated_at' => now()
]);
                // Update product stock
                DB::table('produk')
                    ->where('id_produk', $request->product_id)
                    ->decrement('stok', $request->quantity);

                DB::commit();

                $transaction = DB::table('transaksi')
                               ->leftJoin('admin', 'transaksi.fid_admin', '=', 'admin.id')
                               ->leftJoin('produk', 'transaksi.fid_produk', '=', 'produk.id_produk')
                               ->select(
                                   'transaksi.id_transaksi as id',
                                   'transaksi.tanggal_pembelian as transaction_date',
                                   'transaksi.total_harga as total_amount',
                                   'transaksi.detail as description',
                                   'transaksi.total_keuntungan as total_profit',
                                   'admin.username as cashier_name',
                                   'produk.nama_produk as product_name'
                               )
                               ->where('transaksi.id_transaksi', $transactionId)
                               ->first();

                return response()->json([
                    'success' => true,
                    'message' => 'Transaksi berhasil dibuat',
                    'data' => [
                        'id' => $transaction->id,
                        'transaction_date' => $transaction->transaction_date,
                        'total_amount' => (float)$transaction->total_amount,
                        'description' => $transaction->description,
                        'total_profit' => (float)$transaction->total_profit,
                        'cashier_name' => $transaction->cashier_name,
                        'product_name' => $transaction->product_name
                    ]
                ], 201);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
        } catch (\Exception $e) {
            Log::error('Create transaction error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat transaksi: ' . $e->getMessage()
            ], 500);
        }
    });

    Route::get('/{id}', function ($id) {
        try {
            $transaction = DB::table('transaksi')
                          ->leftJoin('admin', 'transaksi.fid_admin', '=', 'admin.id')
                          ->leftJoin('produk', 'transaksi.fid_produk', '=', 'produk.id_produk')
                          ->select(
                              'transaksi.id_transaksi as id',
                              'transaksi.tanggal_pembelian as transaction_date',
                              'transaksi.total_harga as total_amount',
                              'transaksi.detail as description',
                              'transaksi.total_keuntungan as total_profit',
                              'admin.username as cashier_name',
                              'admin.email as cashier_email',
                              'produk.nama_produk as product_name',
                              'produk.harga_jual as product_price',
                              'produk.modal as product_cost',
                              'produk.gambar as product_image'
                          )
                          ->where('transaksi.id_transaksi', $id)
                          ->first();

            if (!$transaction) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaksi tidak ditemukan'
                ], 404);
            }

            $productPhotoUrl = null;
            if (!empty($transaction->product_image)) {
                if (strpos($transaction->product_image, 'http') === false) {
                    $productPhotoUrl = url('storage/' . $transaction->product_image);
                } else {
                    $productPhotoUrl = $transaction->product_image;
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $transaction->id,
                    'transaction_date' => $transaction->transaction_date,
                    'total_amount' => (float)$transaction->total_amount,
                    'description' => $transaction->description,
                    'total_profit' => (float)$transaction->total_profit,
                    'cashier_name' => $transaction->cashier_name,
                    'cashier_email' => $transaction->cashier_email,
                    'product_name' => $transaction->product_name,
                    'product_price' => (float)$transaction->product_price,
                    'product_cost' => (float)$transaction->product_cost,
                    'product_photo_url' => $productPhotoUrl
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Get transaction detail error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail transaksi: ' . $e->getMessage()
            ], 500);
        }
    });

Route::delete('/{id}', function ($id) {
        try {
            Log::info('Deleting product:', ['id' => $id]);

            $product = DB::table('produk')->where('id_produk', $id)->first();
            
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan'
                ], 404);
            }

            // Hapus gambar produk jika ada
            if (!empty($product->gambar)) {
                try {
                    Storage::disk('public')->delete($product->gambar);
                    Log::info('Product image deleted:', ['path' => $product->gambar]);
                } catch (\Exception $e) {
                    Log::error('Error deleting product image: ' . $e->getMessage());
                    // Lanjutkan hapus produk meskipun gagal hapus gambar
                }
            }

            // Hapus barcode terkait jika ada
            try {
                DB::table('product_barcodes')->where('product_id', $id)->delete();
            } catch (\Exception $e) {
                Log::error('Error deleting product barcodes: ' . $e->getMessage());
                // Lanjutkan hapus produk meskipun gagal hapus barcode
            }

            // Hapus produk
            $deleted = DB::table('produk')->where('id_produk', $id)->delete();

            if ($deleted) {
                Log::info('Product deleted successfully:', ['id' => $id]);
                return response()->json([
                    'success' => true,
                    'message' => 'Produk berhasil dihapus'
                ]);
            } else {
                Log::error('Failed to delete product:', ['id' => $id]);
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus produk'
                ], 500);
            }

        } catch (\Exception $e) {
            Log::error('Delete product error: ' . $e->getMessage());
            Log::error('Delete product trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    });


    // Get transactions by date range
    Route::get('/report/summary', function (Request $request) {
        try {
            $startDate = $request->query('start_date', now()->startOfMonth()->format('Y-m-d'));
            $endDate = $request->query('end_date', now()->format('Y-m-d'));

            $summary = DB::table('transaksi')
                ->whereBetween('tanggal_pembelian', [$startDate, $endDate])
                ->select(
                    DB::raw('COUNT(*) as total_transactions'),
                    DB::raw('SUM(CAST(total_harga AS DECIMAL(15,2))) as total_revenue'),
                    DB::raw('SUM(CAST(total_keuntungan AS DECIMAL(15,2))) as total_profit')
                )
                ->first();

            return response()->json([
                'success' => true,
                'data' => [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'total_transactions' => $summary->total_transactions,
                    'total_revenue' => (float)$summary->total_revenue,
                    'total_profit' => (float)$summary->total_profit
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Get transaction summary error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil summary transaksi: ' . $e->getMessage()
            ], 500);
        }
    });
});

// TEST DB CONNECTION
Route::get('/test-db', function () {
    try {
        $tables = DB::select('SHOW TABLES');
        $tableList = array_map(function($table) {
            return array_values((array)$table)[0];
        }, $tables);
        
        return response()->json([
            'success' => true,
            'message' => 'Database connected successfully',
            'tables' => $tableList
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Database connection failed: ' . $e->getMessage()
        ], 500);
    }
});

// HEALTH CHECK
Route::get('/health', function () {
    try {
        $dbConnected = DB::connection()->getPdo();
        $tables = ['admin', 'kategori', 'produk', 'transaksi'];
        $tableStatus = [];

        foreach ($tables as $table) {
            $exists = DB::select("SHOW TABLES LIKE '$table'");
            $tableStatus[$table] = !empty($exists);
        }

        return response()->json([
            'success' => true,
            'message' => 'System is healthy',
            'database' => 'Connected',
            'tables' => $tableStatus,
            'timestamp' => now()->toDateTimeString()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Health check failed: ' . $e->getMessage()
        ], 500);
    }
});

// KASIR DASHBOARD ROUTES - IMPROVED
Route::prefix('kasir')->group(function () {
    
    // Kasir dashboard stats - IMPROVED
    Route::get('/dashboard/stats', function (Request $request) {
        try {
            $cashierId = $request->query('cashier_id');
            $today = now()->format('Y-m-d');

            if (!$cashierId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cashier ID diperlukan'
                ], 400);
            }

            // Total transactions today for this cashier
            $totalTransactionsToday = DB::table('transaksi')
                ->whereDate('tanggal_pembelian', $today)
                ->where('fid_admin', $cashierId)
                ->count();

            // Revenue today for this cashier
            $revenueToday = DB::table('transaksi')
                ->whereDate('tanggal_pembelian', $today)
                ->where('fid_admin', $cashierId)
                ->sum(DB::raw('CAST(total_harga AS DECIMAL(15,2))'));

            // Total profit today
            $totalProfit = DB::table('transaksi')
                ->whereDate('tanggal_pembelian', $today)
                ->where('fid_admin', $cashierId)
                ->sum(DB::raw('CAST(total_keuntungan AS DECIMAL(15,2))'));

            // Total available products
            $totalProducts = DB::table('produks')
                ->where('ketersediaan', 'tersedia')
                ->count();

            // Average transaction amount
            $averageTransaction = $totalTransactionsToday > 0 ? 
                $revenueToday / $totalTransactionsToday : 0;

            // Products sold today (count total products in transactions)
            $productsSold = DB::table('transaksi')
                ->whereDate('tanggal_pembelian', $today)
                ->where('fid_admin', $cashierId)
                ->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'totalTransactionsToday' => $totalTransactionsToday,
                    'revenueToday' => (float)$revenueToday,
                    'totalProducts' => $totalProducts,
                    'averageTransaction' => round((float)$averageTransaction, 2),
                    'successfulTransactions' => $totalTransactionsToday, // All transactions are considered successful
                    'productsSold' => $productsSold,
                    'totalProfit' => (float)$totalProfit
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Kasir dashboard stats error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil statistik dashboard kasir: ' . $e->getMessage()
            ], 500);
        }
    });

// Recent transactions - DENGAN created_at
Route::get('/dashboard/transactions/recent', function () {
    try {
        $transactions = DB::table('transaksi')
            ->leftJoin('admin', 'transaksi.fid_admin', '=', 'admin.id')
            ->leftJoin('produk', 'transaksi.fid_produk', '=', 'produk.id_produk')
            ->select(
                'transaksi.id_transaksi as id',
                'transaksi.tanggal_pembelian as transaction_date',
                'transaksi.total_harga as total_amount',
                'transaksi.detail as description',
                'transaksi.total_keuntungan as total_profit',
                'admin.username as cashier_name',
                'produk.nama_produk as product_name',
                'transaksi.created_at' // PASTIKAN INI DIPILIH
            )
            ->orderBy('transaksi.created_at', 'desc') // URUTKAN BERDASARKAN created_at
            ->limit(5)
            ->get();

        // Gunakan created_at untuk waktu yang akurat
        $transactions = $transactions->map(function ($transaction) {
            if ($transaction->created_at) {
                $transaction->transaction_date = \Carbon\Carbon::parse($transaction->created_at)->toISOString();
            } else if ($transaction->transaction_date) {
                // Fallback ke tanggal_pembelian jika created_at tidak ada
                $timePart = now()->format('H:i:s');
                $transaction->transaction_date = \Carbon\Carbon::parse($transaction->transaction_date . ' ' . $timePart)->toISOString();
            }
            return $transaction;
        });

        return response()->json([
            'success' => true,
            'data' => $transactions
        ]);
    } catch (\Exception $e) {
        Log::error('Recent transactions error: ' . $e->getMessage());
        return response()->json([
            'success' => true,
            'data' => []
        ]);
    }
});

    // Low stock products for kasir - IMPROVED
    Route::get('/dashboard/products/low-stock', function (Request $request) {
        try {
            $threshold = $request->query('threshold', 10);

            $lowStockProducts = DB::table('produk')
                ->leftJoin('kategori', 'produk.fid_kategori', '=', 'kategori.id')
                ->select(
                    'produk.id_produk as id',
                    'produk.nama_produk as name',
                    'produk.stok as stock',
                    'produk.harga_jual as price',
                    'kategori.kategori as category_name'
                )
                ->where('produk.stok', '<=', $threshold)
                ->where('produk.ketersediaan', 'tersedia')
                ->orderBy('produk.stok', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $lowStockProducts
            ]);
        } catch (\Exception $e) {
            Log::error('Low stock products error: ' . $e->getMessage());
            return response()->json([
                'success' => true,
                'data' => []
            ]);
        }
    });
});






// KASIR DASHBOARD ROUTES - IMPROVED dengan struktur tabel yang benar
Route::prefix('kasir')->group(function () {
    
    // Kasir dashboard stats - IMPROVED dengan struktur tabel
    Route::get('/dashboard/stats', function (Request $request) {
        try {
            $cashierId = $request->query('cashier_id');
            $today = now()->format('Y-m-d');

            if (!$cashierId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cashier ID diperlukan'
                ], 400);
            }

            // Verifikasi kasir exists
            $cashier = DB::table('admin')->where('id', $cashierId)->where('level', 'kasir')->first();
            if (!$cashier) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kasir tidak ditemukan'
                ], 404);
            }

            // Total transactions today for this cashier
            $totalTransactionsToday = DB::table('transaksi')
                ->whereDate('tanggal_pembelian', $today)
                ->where('fid_admin', $cashierId)
                ->count();

            // Revenue today for this cashier
            $revenueToday = DB::table('transaksi')
                ->whereDate('tanggal_pembelian', $today)
                ->where('fid_admin', $cashierId)
                ->sum(DB::raw('COALESCE(CAST(total_harga AS DECIMAL(15,2)), 0)'));

            // Total profit today
            $totalProfit = DB::table('transaksi')
                ->whereDate('tanggal_pembelian', $today)
                ->where('fid_admin', $cashierId)
                ->sum(DB::raw('COALESCE(CAST(total_keuntungan AS DECIMAL(15,2)), 0)'));

            // Total available products
            $totalProducts = DB::table('produk')
                ->where('ketersediaan', 'tersedia')
                ->count();

            // Products sold today (count total products in transactions)
            $productsSold = DB::table('transaksi')
                ->whereDate('tanggal_pembelian', $today)
                ->where('fid_admin', $cashierId)
                ->count();

            // Average transaction amount
            $averageTransaction = $totalTransactionsToday > 0 ? 
                $revenueToday / $totalTransactionsToday : 0;

            // Low stock products (stok <= 10)
            $lowStockProducts = DB::table('produk')
                ->where('stok', '<=', 10)
                ->where('ketersediaan', 'tersedia')
                ->count();

            // Total categories
            $totalCategories = DB::table('kategori')->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'totalTransactionsToday' => $totalTransactionsToday,
                    'revenueToday' => (float)$revenueToday,
                    'totalProducts' => $totalProducts,
                    'averageTransaction' => round((float)$averageTransaction, 2),
                    'successfulTransactions' => $totalTransactionsToday,
                    'productsSold' => $productsSold,
                    'totalProfit' => (float)$totalProfit,
                    'lowStockProducts' => $lowStockProducts,
                    'totalCategories' => $totalCategories,
                    'cashierName' => $cashier->username
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Kasir dashboard stats error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil statistik dashboard kasir: ' . $e->getMessage()
            ], 500);
        }
    });

    // Kasir recent transactions - IMPROVED dengan struktur tabel
    Route::get('/dashboard/transactions/recent', function (Request $request) {
        try {
            $cashierId = $request->query('cashier_id');
            $limit = $request->query('limit', 5);

            if (!$cashierId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cashier ID diperlukan'
                ], 400);
            }

            $transactions = DB::table('transaksi')
                ->leftJoin('produk', 'transaksi.fid_produk', '=', 'produk.id_produk')
                ->leftJoin('kategori', 'produk.fid_kategori', '=', 'kategori.id')
                ->select(
                    'transaksi.id_transaksi as id',
                    'transaksi.tanggal_pembelian as transaction_date',
                    'transaksi.total_harga as total_amount',
                    'transaksi.detail as description',
                    'transaksi.total_keuntungan as profit',
                    'produk.nama_produk as product_name',
                    'produk.harga_jual as product_price',
                    'kategori.kategori as category_name'
                )
                ->where('transaksi.fid_admin', $cashierId)
                ->orderBy('transaksi.tanggal_pembelian', 'desc')
                ->limit($limit)
                ->get();

            // Convert prices to float
            $transactions = $transactions->map(function ($transaction) {
                return [
                    'id' => $transaction->id,
                    'transaction_date' => $transaction->transaction_date,
                    'total_amount' => $transaction->total_amount ? (float)$transaction->total_amount : 0,
                    'description' => $transaction->description,
                    'profit' => $transaction->profit ? (float)$transaction->profit : 0,
                    'product_name' => $transaction->product_name,
                    'product_price' => $transaction->product_price ? (float)$transaction->product_price : 0,
                    'category_name' => $transaction->category_name
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $transactions
            ]);
        } catch (\Exception $e) {
            Log::error('Kasir recent transactions error: ' . $e->getMessage());
            return response()->json([
                'success' => true,
                'data' => []
            ]);
        }
    });

    // Low stock products for kasir - IMPROVED dengan struktur tabel
    Route::get('/dashboard/products/low-stock', function (Request $request) {
        try {
            $threshold = $request->query('threshold', 10);

            $lowStockProducts = DB::table('produks')
                ->leftJoin('kategoris', 'produks.fid_kategori', '=', 'kategoris.id')
                ->select(
                    'produks.id as id',
                    'produks.nama_produk as name',
                    'produks.stok as stock',
                    'produks.harga_jual as price',
                    'produks.ketersediaan as availability',
                    'produks.gambar as image',
                    'kategoris.kategori as category_name'
                )
                ->where('produks.stok', '<=', $threshold)
                ->where('produks.ketersediaan', 'tersedia')
                ->orderBy('produks.stok', 'asc')
                ->get();

            // Process photo URLs and convert prices
            $lowStockProducts = $lowStockProducts->map(function ($product) {
                $photoUrl = null;
                if (!empty($product->image)) {
                    if (strpos($product->image, 'http') === false) {
                        $photoUrl = url('storage/' . $product->image);
                    } else {
                        $photoUrl = $product->image;
                    }
                }
                
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'stock' => $product->stock,
                    'price' => $product->price ? (float)$product->price : 0,
                    'availability' => $product->availability,
                    'category_name' => $product->category_name,
                    'photo_url' => $photoUrl
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $lowStockProducts
            ]);
        } catch (\Exception $e) {
            Log::error('Low stock products error: ' . $e->getMessage());
            return response()->json([
                'success' => true,
                'data' => []
            ]);
        }
    });

    // Revenue data for kasir - IMPROVED dengan struktur tabel
    Route::get('/dashboard/revenue', function (Request $request) {
        try {
            $cashierId = $request->query('cashier_id');
            $days = $request->query('days', 7);

            if (!$cashierId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cashier ID diperlukan'
                ], 400);
            }

            $revenueData = [];
            $today = now();
            
            for ($i = $days - 1; $i >= 0; $i--) {
                $date = $today->copy()->subDays($i)->format('Y-m-d');
                
                // Hitung total revenue untuk hari tersebut berdasarkan kasir
                $revenue = DB::table('transaksi')
                    ->whereDate('tanggal_pembelian', $date)
                    ->where('fid_admin', $cashierId)
                    ->sum(DB::raw('COALESCE(CAST(total_harga AS DECIMAL(15,2)), 0)'));
                    
                $revenueData[] = [
                    'date' => $today->copy()->subDays($i)->format('d M'),
                    'day' => $today->copy()->subDays($i)->locale('id')->shortDayName,
                    'revenue' => (float)$revenue,
                    'original_date' => $date
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $revenueData,
                'total_days' => $days
            ]);
        } catch (\Exception $e) {
            Log::error('Kasir revenue data error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data revenue: ' . $e->getMessage()
            ], 500);
        }
    });

    // Get all products for kasir
    Route::get('/products', function (Request $request) {
        try {
            $query = DB::table('produks')
                      ->leftJoin('kategoris', 'produks.fid_kategori', '=', 'kategoris.id')
                      ->select(
                          'produks.id as id',
                          'produks.nama_produk as name',
                          'produks.deskripsi as description',
                          'produks.harga_jual as price',
                          'produks.stok as stock',
                          'produks.modal as cost_price',
                          'produks.keuntungan as profit',
                          'produks.fid_kategori as category_id',
                          'produks.gambar as image',
                          'produks.ketersediaan as availability',
                          'produks.estimasi as estimate',
                          'kategoris.kategori as category_name'
                      )
                      ->where('produks.ketersediaan', 'tersedia');

            // Filter by category
            if ($request->has('category_id') && $request->category_id) {
                $query->where('produk.fid_kategori', $request->category_id);
            }

            // Search by name
            if ($request->has('search') && $request->search) {
                $query->where('produk.nama_produk', 'like', '%' . $request->search . '%');
            }

            $products = $query->orderBy('produk.nama_produk', 'asc')->get();

            // Process photo URLs and convert prices to float
            $productsWithPhoto = $products->map(function ($product) {
                $photoUrl = null;
                if (!empty($product->image)) {
                    if (strpos($product->image, 'http') === false) {
                        $photoUrl = url('storage/' . $product->image);
                    } else {
                        $photoUrl = $product->image;
                    }
                }
                
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'price' => $product->price ? (float)$product->price : 0,
                    'stock' => $product->stock,
                    'cost_price' => $product->cost_price ? (float)$product->cost_price : 0,
                    'profit' => $product->profit ? (float)$product->profit : 0,
                    'category_id' => $product->category_id,
                    'category_name' => $product->category_name,
                    'image' => $product->image,
                    'photo_url' => $photoUrl,
                    'availability' => $product->availability,
                    'estimate' => $product->estimate
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $productsWithPhoto
            ]);
            
        } catch (\Exception $e) {
            Log::error('Get kasir products error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data produk'
            ], 500);
        }
    });

    // Get all categories for kasir
    Route::get('/categories', function () {
        try {
            $categories = DB::table('kategori')
                          ->select('id', 'kategori as name', 'gambar as image')
                          ->orderBy('kategori', 'asc')
                          ->get();

            // Process photo URLs
            $categoriesWithPhoto = $categories->map(function ($category) {
                $photoUrl = null;
                if (!empty($category->image)) {
                    if (strpos($category->image, 'http') === false) {
                        $photoUrl = url('storage/' . $category->image);
                    } else {
                        $photoUrl = $category->image;
                    }
                }
                
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'image' => $category->image,
                    'photo_url' => $photoUrl
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $categoriesWithPhoto
            ]);
            
        } catch (\Exception $e) {
            Log::error('Get kasir categories error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data kategori'
            ], 500);
        }
    });

    // Create transaction for kasir
    Route::post('/transactions', function (Request $request) {
        try {
            Log::info('Create kasir transaction request:', $request->all());

            $validator = Validator::make($request->all(), [
                'cashier_id' => 'required|exists:admin,id',
                'product_id' => 'required|exists:produk,id_produk',
                'quantity' => 'required|integer|min:1',
                'total_amount' => 'required|numeric|min:0',
                'description' => 'nullable|string|max:255'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            DB::beginTransaction();

            try {
                // Get product details
                $product = DB::table('produk')->where('id_produk', $request->product_id)->first();
                if (!$product) {
                    throw new \Exception('Produk tidak ditemukan');
                }

                // Check stock
                if ($product->stok < $request->quantity) {
                    throw new \Exception('Stok produk tidak cukup. Stok tersedia: ' . $product->stok);
                }

                // Calculate profit
                $cost = (float)$product->modal * $request->quantity;
                $revenue = (float)$request->total_amount;
                $profit = $revenue - $cost;

              // Di semua endpoint create transaction, tambahkan:
$transactionId = DB::table('transaksi')->insertGetId([
    'tanggal_pembelian' => now()->format('Y-m-d'), // Tetap simpan tanggal
    'total_harga' => $request->total_amount,
    'fid_admin' => $request->cashier_id,
    'fid_produk' => $request->product_id,
    'detail' => $request->description,
    'total_keuntungan' => $profit,
    'created_at' => now(), // TIMESTAMP LENGKAP
    'updated_at' => now()
]);

                // Update product stock
                DB::table('produk')
                    ->where('id_produk', $request->product_id)
                    ->decrement('stok', $request->quantity);

                DB::commit();

                $transaction = DB::table('transaksi')
                                ->leftJoin('produks', 'transaksi.fid_produk', '=', 'produks.id')
                                ->leftJoin('kategoris', 'produks.fid_kategori', '=', 'kategoris.id')
                                ->select(
                                    'transaksi.id_transaksi as id',
                                    'transaksi.tanggal_pembelian as transaction_date',
                                    'transaksi.total_harga as total_amount',
                                    'transaksi.detail as description',
                                    'transaksi.total_keuntungan as total_profit',
                                    'produks.nama_produk as product_name',
                                    'kategoris.kategori as category_name'
                                )
                                ->where('transaksi.id_transaksi', $transactionId)
                                ->first();

                return response()->json([
                    'success' => true,
                    'message' => 'Transaksi berhasil dibuat',
                    'data' => [
                        'id' => $transaction->id,
                        'transaction_date' => $transaction->transaction_date,
                        'total_amount' => (float)$transaction->total_amount,
                        'description' => $transaction->description,
                        'total_profit' => (float)$transaction->total_profit,
                        'product_name' => $transaction->product_name,
                        'category_name' => $transaction->category_name
                    ]
                ], 201);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
        } catch (\Exception $e) {
            Log::error('Create kasir transaction error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat transaksi: ' . $e->getMessage()
            ], 500);
        }
    });
});


// CATEGORY ROUTES - IMPROVED VERSION
Route::prefix('categories')->group(function () {
    
    Route::get('/', function () {
        try {
            $categories = DB::table('kategori')
                          ->select('id', 'kategori as name', 'gambar as image')
                          ->orderBy('kategori', 'asc')
                          ->get();

            // Process photo URLs and count products per category
            $categoriesWithStats = $categories->map(function ($category) {
                $photoUrl = null;
                if (!empty($category->image)) {
                    if (strpos($category->image, 'http') === false) {
                        $photoUrl = url('storage/' . $category->image);
                    } else {
                        $photoUrl = $category->image;
                    }
                }
                
                // Count products in this category
                $productCount = DB::table('produk')
                    ->where('fid_kategori', $category->id)
                    ->count();
                
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'image' => $category->image,
                    'photo_url' => $photoUrl,
                    'product_count' => $productCount,
                    'is_popular' => $productCount > 5 // Mark as popular if has more than 5 products
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $categoriesWithStats
            ]);
            
        } catch (\Exception $e) {
            Log::error('Get categories error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data kategori'
            ], 500);
        }
    });

    Route::post('/', function (Request $request) {
        try {
            Log::info('Create category request:', [
                'name' => $request->name,
                'has_image' => $request->hasFile('image')
            ]);

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255|unique:kategori,kategori',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120' // Increased to 5MB
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $imagePath = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = 'category_' . time() . '_' . Str::slug($request->name) . '.' . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs('categories', $filename, 'public');
                Log::info('Category image uploaded:', ['path' => $imagePath]);
            }

            $categoryId = DB::table('kategori')->insertGetId([
                'kategori' => $request->name,
                'gambar' => $imagePath,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $category = DB::table('kategori')->where('id', $categoryId)->first();

            // Process photo URL
            $photoUrl = null;
            if (!empty($category->gambar)) {
                $photoUrl = url('storage/' . $category->gambar);
            }

            // Count products
            $productCount = DB::table('produk')
                ->where('fid_kategori', $categoryId)
                ->count();

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil dibuat',
                'data' => [
                    'id' => $category->id,
                    'name' => $category->kategori,
                    'image' => $category->gambar,
                    'photo_url' => $photoUrl,
                    'product_count' => $productCount,
                    'is_popular' => $productCount > 5
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Create category error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat kategori: ' . $e->getMessage()
            ], 500);
        }
    });

    Route::put('/{id}', function (Request $request, $id) {
        try {
            Log::info('Update category request:', [
                'id' => $id,
                'name' => $request->name,
                'has_image' => $request->hasFile('image')
            ]);

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255|unique:kategori,kategori,' . $id,
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $category = DB::table('kategori')->where('id', $id)->first();
            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori tidak ditemukan'
                ], 404);
            }

            $updateData = [
                'kategori' => $request->name,
                'updated_at' => now()
            ];

            // Update image if provided
            if ($request->hasFile('image')) {
                // Delete old image
                if (!empty($category->gambar)) {
                    Storage::disk('public')->delete($category->gambar);
                    Log::info('Old category image deleted:', ['path' => $category->gambar]);
                }
                
                $image = $request->file('image');
                $filename = 'category_' . time() . '_' . Str::slug($request->name) . '.' . $image->getClientOriginalExtension();
                $updateData['gambar'] = $image->storeAs('categories', $filename, 'public');
                Log::info('New category image uploaded:', ['path' => $updateData['gambar']]);
            }

            DB::table('kategori')->where('id', $id)->update($updateData);

            $updatedCategory = DB::table('kategori')->where('id', $id)->first();

            // Process photo URL
            $photoUrl = null;
            if (!empty($updatedCategory->gambar)) {
                $photoUrl = url('storage/' . $updatedCategory->gambar);
            }

            // Count products
            $productCount = DB::table('produk')
                ->where('fid_kategori', $id)
                ->count();

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil diupdate',
                'data' => [
                    'id' => $updatedCategory->id,
                    'name' => $updatedCategory->kategori,
                    'image' => $updatedCategory->gambar,
                    'photo_url' => $photoUrl,
                    'product_count' => $productCount,
                    'is_popular' => $productCount > 5
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Update category error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate kategori: ' . $e->getMessage()
            ], 500);
        }
    });

    Route::delete('/{id}', function ($id) {
        try {
            $category = DB::table('kategori')->where('id', $id)->first();
            
            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori tidak ditemukan'
                ], 404);
            }

            // Check if category has products
            $productCount = DB::table('produk')->where('fid_kategori', $id)->count();
            if ($productCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghapus kategori yang memiliki produk. Terdapat ' . $productCount . ' produk dalam kategori ini.'
                ], 422);
            }

            // Delete category image
            if (!empty($category->gambar)) {
                Storage::disk('public')->delete($category->gambar);
            }

            DB::table('kategori')->where('id', $id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil dihapus'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Delete category error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus kategori: ' . $e->getMessage()
            ], 500);
        }
    });

    // Get category by ID with detailed stats
    Route::get('/{id}', function ($id) {
        try {
            $category = DB::table('kategori')->where('id', $id)->first();
            
            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori tidak ditemukan'
                ], 404);
            }

            // Get products in this category
            $products = DB::table('produk')
                ->where('fid_kategori', $id)
                ->select('id_produk', 'nama_produk', 'harga_jual', 'stok', 'ketersediaan')
                ->get();

            $totalProducts = $products->count();
            $availableProducts = $products->where('ketersediaan', 'tersedia')->count();
            $totalStock = $products->sum('stok');
            $averagePrice = $totalProducts > 0 ? $products->avg('harga_jual') : 0;

            $photoUrl = null;
            if (!empty($category->gambar)) {
                if (strpos($category->gambar, 'http') === false) {
                    $photoUrl = url('storage/' . $category->gambar);
                } else {
                    $photoUrl = $category->gambar;
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $category->id,
                    'name' => $category->kategori,
                    'image' => $category->gambar,
                    'photo_url' => $photoUrl,
                    'stats' => [
                        'total_products' => $totalProducts,
                        'available_products' => $availableProducts,
                        'total_stock' => $totalStock,
                        'average_price' => (float)$averagePrice,
                        'is_popular' => $totalProducts > 5
                    ],
                    'products' => $products->take(5) // Return first 5 products
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Get category detail error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail kategori'
            ], 500);
        }
    });

    // Bulk delete categories
    Route::post('/bulk-delete', function (Request $request) {
        try {
            $validator = Validator::make($request->all(), [
                'category_ids' => 'required|array',
                'category_ids.*' => 'exists:kategori,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $deletedCount = 0;
            $failedCount = 0;
            $errors = [];

            foreach ($request->category_ids as $categoryId) {
                try {
                    $category = DB::table('kategori')->where('id', $categoryId)->first();
                    
                    // Check if category has products
                    $hasProducts = DB::table('produk')->where('fid_kategori', $categoryId)->exists();
                    if ($hasProducts) {
                        $failedCount++;
                        $errors[] = "Kategori {$category->kategori} memiliki produk dan tidak dapat dihapus";
                        continue;
                    }

                    // Delete category image
                    if (!empty($category->gambar)) {
                        Storage::disk('public')->delete($category->gambar);
                    }

                    DB::table('kategori')->where('id', $categoryId)->delete();
                    $deletedCount++;
                    
                } catch (\Exception $e) {
                    $failedCount++;
                    $errors[] = "Gagal menghapus kategori ID {$categoryId}: " . $e->getMessage();
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Berhasil menghapus {$deletedCount} kategori, gagal {$failedCount}",
                'data' => [
                    'deleted_count' => $deletedCount,
                    'failed_count' => $failedCount,
                    'errors' => $errors
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Bulk delete categories error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus kategori secara massal: ' . $e->getMessage()
            ], 500);
        }
    });
});

// BARCODE ROUTES - COMPLETE FIXED VERSION
Route::prefix('barcode')->middleware('api')->group(function () {
    
    // 1. Generate barcode for product
    Route::post('/generate', function (Request $request) {
        DB::beginTransaction();
        try {
            Log::info('=== BARCODE GENERATE REQUEST ===');
            Log::info('Request data:', $request->all());

            $validator = Validator::make($request->all(), [
                'product_id' => 'required|exists:produk,id_produk',
                'type' => 'nullable|in:EAN13,CODE128,CODE39,EAN8,UPCA,UPCE,QRCODE'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Get product details
            $product = DB::table('produk')
                        ->leftJoin('kategori', 'produk.fid_kategori', '=', 'kategori.id')
                        ->select(
                            'produk.id_produk as id',
                            'produk.nama_produk as name',
                            'produk.harga_jual as price',
                            'produk.stok as stock',
                            'produk.modal as cost_price',
                            'produk.keuntungan as profit',
                            'produk.gambar as image',
                            'produk.ketersediaan as availability',
                            'produk.deskripsi as description',
                            'kategori.kategori as category_name',
                            'produk.estimasi as estimate'
                        )
                        ->where('produk.id_produk', $request->product_id)
                        ->first();

            if (!$product) {
                Log::error('Product not found:', ['product_id' => $request->product_id]);
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan'
                ], 404);
            }

            Log::info('Product found:', ['product' => $product]);

            // Generate EAN13 barcode number
            $barcodeNumber = generateEAN13Number($product->id, $product->price);
            Log::info('Generated barcode number:', ['barcode' => $barcodeNumber]);

            // Check if barcode already exists
            $existingBarcode = DB::table('barcodes')
                                ->where('product_id', $product->id)
                                ->first();

            $barcodeData = [
                'product_name' => $product->name,
                'product_id' => $product->id,
                'price' => $product->price,
                'category' => $product->category_name,
                'stock' => $product->stock,
                'availability' => $product->availability,
                'estimate' => $product->estimate,
                'generated_at' => now()->toISOString()
            ];

            if ($existingBarcode) {
                // Update existing barcode
                DB::table('barcodes')
                    ->where('product_id', $product->id)
                    ->update([
                        'barcode_number' => $barcodeNumber,
                        'barcode_type' => $request->type ?? 'EAN13',
                        'barcode_data' => json_encode($barcodeData),
                        'updated_at' => now()
                    ]);

                $barcodeId = $existingBarcode->id;
                Log::info('Updated existing barcode:', ['barcode_id' => $barcodeId]);
            } else {
                // Insert new barcode
                $barcodeId = DB::table('barcodes')->insertGetId([
                    'product_id' => $product->id,
                    'barcode_number' => $barcodeNumber,
                    'barcode_type' => $request->type ?? 'EAN13',
                    'barcode_data' => json_encode($barcodeData),
                    'generated_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                Log::info('Created new barcode:', ['barcode_id' => $barcodeId]);
            }

            // Update product table with barcode number
            DB::table('produk')
                ->where('id_produk', $product->id)
                ->update([
                    'barcode' => $barcodeNumber // Pastikan kolom 'barcode' ada di tabel produk
                ]);

            DB::commit();

            // Get the final barcode record
            $barcode = DB::table('barcodes')
                        ->where('id', $barcodeId)
                        ->first();

            // Prepare photo URL
            $photoUrl = null;
            if (!empty($product->image)) {
                if (strpos($product->image, 'http') === false) {
                    $photoUrl = url('storage/' . $product->image);
                } else {
                    $photoUrl = $product->image;
                }
            }

            $response = [
                'success' => true,
                'message' => 'Barcode berhasil digenerate',
                'data' => [
                    'barcode_id' => $barcode->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => (float)$product->price,
                    'stock' => (int)$product->stock,
                    'barcode_number' => $barcode->barcode_number,
                    'barcode_type' => $barcode->barcode_type,
                    'product_data' => [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => (float)$product->price,
                        'stock' => (int)$product->stock,
                        'cost_price' => (float)$product->cost_price,
                        'profit' => (float)$product->profit,
                        'description' => $product->description,
                        'category_name' => $product->category_name,
                        'photo_url' => $photoUrl,
                        'availability' => $product->availability,
                        'estimate' => $product->estimate
                    ],
                    'generated_at' => $barcode->generated_at,
                    'scan_url' => url("/api/barcode/scan/{$barcode->barcode_number}")
                ]
            ];

            Log::info('Barcode generate response:', $response);
            return response()->json($response);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Generate barcode error: ' . $e->getMessage());
            Log::error('Error trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage(),
                'debug' => env('APP_DEBUG') ? $e->getTraceAsString() : null
            ], 500);
        }
    });

    // 2. Bulk generate barcodes
    Route::post('/bulk-generate', function (Request $request) {
        DB::beginTransaction();
        try {
            Log::info('Bulk generate barcodes request:', $request->all());

            $validator = Validator::make($request->all(), [
                'product_ids' => 'required|array|min:1',
                'product_ids.*' => 'exists:produk,id_produk',
                'type' => 'nullable|in:EAN13,CODE128,CODE39,EAN8,UPCA,UPCE,QRCODE'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $generated = [];
            $failed = [];

            foreach ($request->product_ids as $productId) {
                try {
                    $product = DB::table('produk')
                                ->where('id_produk', $productId)
                                ->first();

                    if (!$product) {
                        $failed[] = [
                            'product_id' => $productId,
                            'error' => 'Produk tidak ditemukan'
                        ];
                        continue;
                    }

                    // Generate barcode number
                    $barcodeNumber = generateEAN13Number($productId, $product->harga_jual);

                    // Check if already exists
                    $existing = DB::table('barcodes')
                                ->where('product_id', $productId)
                                ->first();

                    $barcodeData = [
                        'product_name' => $product->nama_produk,
                        'product_id' => $productId,
                        'price' => $product->harga_jual,
                        'stock' => $product->stok,
                        'generated_at' => now()->toISOString()
                    ];

                    if ($existing) {
                        DB::table('barcodes')
                            ->where('product_id', $productId)
                            ->update([
                                'barcode_number' => $barcodeNumber,
                                'barcode_type' => $request->type ?? 'EAN13',
                                'barcode_data' => json_encode($barcodeData),
                                'updated_at' => now()
                            ]);
                    } else {
                        DB::table('barcodes')->insert([
                            'product_id' => $productId,
                            'barcode_number' => $barcodeNumber,
                            'barcode_type' => $request->type ?? 'EAN13',
                            'barcode_data' => json_encode($barcodeData),
                            'generated_at' => now(),
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                    }

                    // Update product table
                    DB::table('produk')
                        ->where('id_produk', $productId)
                        ->update(['barcode' => $barcodeNumber]);

                    $generated[] = [
                        'product_id' => $productId,
                        'product_name' => $product->nama_produk,
                        'barcode_number' => $barcodeNumber,
                        'barcode_type' => $request->type ?? 'EAN13'
                    ];

                } catch (\Exception $e) {
                    $failed[] = [
                        'product_id' => $productId,
                        'error' => $e->getMessage()
                    ];
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => sprintf(
                    'Berhasil generate %d barcode, gagal %d',
                    count($generated),
                    count($failed)
                ),
                'data' => [
                    'total_generated' => count($generated),
                    'total_failed' => count($failed),
                    'generated' => $generated,
                    'failed' => $failed
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Bulk generate error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate barcode massal: ' . $e->getMessage()
            ], 500);
        }
    });

    // 3. Search product by barcode
    Route::get('/search/{barcode}', 'App\Http\Controllers\BarcodeController@search');

    // 4. Scan barcode (real-time scanning)
    Route::get('/scan/{barcode}', 'App\Http\Controllers\BarcodeController@scan');

    // 5. Get all barcodes
    Route::get('/', function () {
        try {
            $barcodes = DB::table('barcodes')
                        ->join('produk', 'barcodes.product_id', '=', 'produk.id_produk')
                        ->leftJoin('kategori', 'produk.fid_kategori', '=', 'kategori.id')
                        ->select(
                            'barcodes.id',
                            'barcodes.barcode_number',
                            'barcodes.barcode_type',
                            'barcodes.generated_at',
                            'produk.id_produk as product_id',
                            'produk.nama_produk as product_name',
                            'produk.harga_jual as price',
                            'produk.stok as stock',
                            'produk.ketersediaan as availability',
                            'kategori.kategori as category_name'
                        )
                        ->orderBy('barcodes.created_at', 'desc')
                        ->get();

            return response()->json([
                'success' => true,
                'data' => $barcodes
            ]);

        } catch (\Exception $e) {
            Log::error('Get barcodes error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data barcode'
            ], 500);
        }
    });

    // 6. Get barcode by product ID
    Route::get('/product/{productId}', function ($productId) {
        try {
            $barcode = DB::table('barcodes')
                        ->where('product_id', $productId)
                        ->first();

            if (!$barcode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Barcode tidak ditemukan untuk produk ini'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $barcode
            ]);

        } catch (\Exception $e) {
            Log::error('Get barcode by product error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil barcode'
            ], 500);
        }
    });

    // 7. Delete barcode
    Route::delete('/{id}', function ($id) {
        try {
            $barcode = DB::table('barcodes')->where('id', $id)->first();
            
            if (!$barcode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Barcode tidak ditemukan'
                ], 404);
            }

            DB::table('barcodes')->where('id', $id)->delete();

            // Update product table (remove barcode)
            DB::table('produk')
                ->where('id_produk', $barcode->product_id)
                ->update(['barcode' => null]);

            return response()->json([
                'success' => true,
                'message' => 'Barcode berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            Log::error('Delete barcode error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus barcode'
            ], 500);
        }
    });

    // 8. Test endpoint
    Route::get('/test', function () {
        return response()->json([
            'success' => true,
            'message' => 'Barcode API is working',
            'endpoints' => [
                'POST /generate' => 'Generate barcode for product',
                'POST /bulk-generate' => 'Generate barcodes for multiple products',
                'GET /search/{barcode}' => 'Search product by barcode',
                'GET /scan/{barcode}' => 'Scan barcode',
                'GET /' => 'Get all barcodes',
                'GET /product/{id}' => 'Get barcode by product ID',
                'DELETE /{id}' => 'Delete barcode'
            ]
        ]);
    });
});

// GANTI fungsi generateEAN13Number dengan yang lebih sederhana
function generateEAN13Number($productId, $price) {
    try {
        // Create base number - simple version
        $base = '89' . str_pad($productId, 5, '0', STR_PAD_LEFT);
        
        // Ensure we have 12 digits
        $base = str_pad($base, 12, '0', STR_PAD_RIGHT);
        
        // Simple check digit calculation
        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $digit = (int)$base[$i];
            $sum += ($i % 2 == 0) ? $digit : $digit * 3;
        }
        
        $checkDigit = (10 - ($sum % 10)) % 10;
        
        return $base . $checkDigit;
    } catch (\Exception $e) {
        // Fallback jika ada error
        return '89' . str_pad($productId, 10, '0', STR_PAD_LEFT) . rand(0, 9);
    }
}