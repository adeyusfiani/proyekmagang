<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DoorLog;
use App\Models\LightLog;
use App\Models\TemperatureReading;
use Illuminate\Support\Facades\Auth;

class ApiController extends Controller
{
    /**
     * Menangani permintaan dari perangkat pintu IoT.
     */
    public function handlePintu(Request $request)
    {
        // Logika untuk menyimpan log pintu ke database
        DoorLog::create([
            'guru_id' => $request->guru_id, // Asumsi ID guru dikirim dari aplikasi frontend
            'action' => 'open', // Atau 'failed_attempt'
        ]);

        // Di sini kamu bisa tambahkan logika untuk mengirim perintah ke perangkat IoT
        // Misalnya: return response()->json(['command' => 'buka_pintu']);

        return response()->json(['message' => 'Perintah pintu berhasil diterima']);
    }

    /**
     * Menangani permintaan dari perangkat lampu IoT.
     */
    public function handleLampu(Request $request)
    {
        // Logika untuk menyimpan log lampu ke database
        LightLog::create([
            'guru_id' => $request->guru_id,
            'lamp_id' => $request->lamp_id,
            'status' => $request->status, // 'on' atau 'off'
        ]);

        // Di sini kamu bisa tambahkan logika untuk mengirim perintah ke perangkat IoT
        // Misalnya: return response()->json(['command' => 'nyalakan_lampu_1']);

        return response()->json(['message' => 'Perintah lampu berhasil diterima']);
    }

    /**
     * Menerima data suhu dari sensor IoT.
     */
    public function handleSuhu(Request $request)
    {
        // Logika untuk menyimpan pembacaan suhu ke database
        TemperatureReading::create([
            'temperature' => $request->temperature,
        ]);

        return response()->json(['message' => 'Data suhu berhasil disimpan']);
    }
    use App\Models\DoorLog;

// ...
    public function getLogs()
    {
    $doorLogs = DoorLog::with('guru')->latest()->take(10)->get();
    return response()->json(['doorLogs' => $doorLogs]);
    }
}