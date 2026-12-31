<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /** Batas angka supaya hasil kali harga dan jumlah tetap aman di kolom BIGINT. */
    protected const MAKS_RUPIAH = 1_000_000_000;

    protected const MAKS_JUMLAH = 100_000;
}
