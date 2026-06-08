<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;

class PDFController extends Controller
{
    public function generate()
    {
        $data = [
            'judul' => 'Struk Pembayaran',
            'tanggal' => now(),
        ];

        $pdf = Pdf::loadView('pdf.struk', $data);
        return $pdf->download('struk.pdf');
    }
}
