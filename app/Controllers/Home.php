<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('home');
    }

    public function tugas1(): string
    {
        return view('tugas1');
    }

    public function tugas2(): string
    {
        return view('tugas2');
    }

    public function tugas3(): string
    {
        return view('tugas3');
    }

    public function tugas4(): string
    {
        return view('tugas4');
    }

    public function tugasAkhir(): string
    {
        return view('tugas_akhir');
    }
}
