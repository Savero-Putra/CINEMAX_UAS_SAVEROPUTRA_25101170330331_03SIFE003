<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Barryvdh\DomPDF\Facade\Pdf;

class FilmExportController extends Controller
{
    public function exportPdf()
    {
        $films = Film::all();

        $pdf = Pdf::loadView('admin.films.pdf', compact('films'));

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('Laporan_Data_Film_CINEMAX.pdf');
    }
}
