<?php

namespace App\Http\Controllers\Sistema;

use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use Illuminate\Http\Request;

class AuditoriaController extends Controller
{
    public function index()
    {
        $this->authorize('auditoria.index');
        $auditLogs = Auditoria::with('user')->orderBy('created_at', 'desc')->paginate(20);
        return view('sistema.auditoria.index', compact('auditLogs'));
    }
}
