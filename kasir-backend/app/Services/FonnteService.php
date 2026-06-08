<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    protected $apiKey;
    protected $url;
    
    public function __construct()
    {
        $this->apiKey = env('FONNTE_API_KEY');
        $this->url = env('FONNTE_URL', 'https://api.fonnte.com/send');
    }
    
    /**
     * Kirim pesan WhatsApp via Fonnte
     */
    public function sendMessage($target, $message)
    {
        try {
            Log::info('Mengirim WhatsApp ke: ' . $target);
            
            $response = Http::withHeaders([
                'Authorization' => $this->apiKey
            ])->post($this->url, [
                'target' => $target,
                'message' => $message,
                'countryCode' => '62', // untuk Indonesia
            ]);
            
            if ($response->successful()) {
                $result = $response->json();
                Log::info('WhatsApp berhasil dikirim', ['response' => $result]);
                return true;
            } else {
                Log::error('WhatsApp gagal', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return false;
            }
            
        } catch (\Exception $e) {
            Log::error('WhatsApp exception: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Kirim OTP via WhatsApp
     */
    public function sendOtp($phone, $otp, $name)
    {
        // Format nomor telepon (hapus 0 di depan, ganti dengan 62)
        $phone = $this->formatPhoneNumber($phone);
        
        $message = "🔐 *Kode OTP Perubahan Password*\n\n";
        $message .= "Halo *{$name}*,\n\n";
        $message .= "Kode OTP Anda: *{$otp}*\n";
        $message .= "Berlaku selama 5 menit.\n\n";
        $message .= "Jangan bagikan kode ini kepada siapapun!\n\n";
        $message .= "Terima kasih,\n";
        $message .= config('app.name');
        
        return $this->sendMessage($phone, $message);
    }
    
    /**
     * Format nomor telepon ke format internasional
     */
    private function formatPhoneNumber($phone)
    {
        // Hapus semua karakter non-digit
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Jika diawali 0, ganti dengan 62
        if (substr($phone, 0, 1) == '0') {
            $phone = '62' . substr($phone, 1);
        }
        
        // Jika diawali 62, biarkan
        // Jika tidak diawali 62, tambahkan 62 di depan
        if (substr($phone, 0, 2) != '62') {
            $phone = '62' . $phone;
        }
        
        return $phone;
    }
}