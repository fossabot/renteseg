<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SftpRentesegController extends Controller
{
    public function index()  {
        $content=Storage::disk('sftp_ren')->allFiles('/26');
        dd($content);
    }
}
