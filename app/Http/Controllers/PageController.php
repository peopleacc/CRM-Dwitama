<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.dashboard');
    }

    public function suratJalan(): View
    {
        return view('pages.document', ['title' => 'Surat Jalan']);
    }

    public function suratKembali(): View
    {
        return view('pages.document', ['title' => 'Surat Kembali']);
    }

    public function invoice(): View
    {
        return view('pages.document', ['title' => 'Invoice']);
    }

    public function beritaAcara(): View
    {
        return view('pages.document', ['title' => 'Berita Acara']);
    }
}

