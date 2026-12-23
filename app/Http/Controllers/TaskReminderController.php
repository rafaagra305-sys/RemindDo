<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskReminder;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskReminderController extends Controller
{
    /**
     * Simpan atau perbarui custom reminder untuk sebuah tugas.
     * Preset: 'h-1', '3_jam', '1_jam', atau 'custom'
     */
    public function storeOrUpdate(Request $request, Task $task): JsonResponse
    {
        $validated = $request->validate([
            'tipe_offset' => 'required|in:h-1,3_jam,1_jam,custom',
            'waktu_kirim' => 'required_if:tipe_offset,custom|nullable|date',
        ]);

        // Pastikan tugas punya deadline jika memakai preset
        if ($validated['tipe_offset'] !== 'custom' && empty($task->deadline)) {
            return response()->json([
                'message' => 'Tugas ini belum memiliki deadline, tidak bisa menggunakan preset reminder.',
            ], 422);
        }

        // Hitung waktu_kirim berdasarkan tipe_offset
        $waktuKirim = $this->calculateReminderTime(
            $validated['tipe_offset'],
            $task->deadline,
            $validated['waktu_kirim'] ?? null
        );

        // Cegah jadwal reminder di masa lalu
        if ($waktuKirim->isPast()) {
            return response()->json([
                'message' => 'Waktu pengiriman reminder sudah terlewat. Pilih preset lain atau atur waktu custom.',
                'calculated_time' => $waktuKirim->toDateTimeString(),
            ], 422);
        }

        // Simpan atau update (reset status_kirim ke 'pending' jika jadwal diubah)
        $reminder = TaskReminder::updateOrCreate(
            ['task_id' => $task->id],
            [
                'tipe_offset'  => $validated['tipe_offset'],
                'waktu_kirim'  => $waktuKirim,
                'status_kirim' => 'pending',
            ]
        );

        return response()->json([
            'message' => 'Jadwal reminder berhasil disimpan.',
            'data'    => $reminder,
        ], 200);
    }

    /**
     * Ambil detail reminder dari sebuah tugas.
     */
    public function show(Task $task): JsonResponse
    {
        $reminder = TaskReminder::where('task_id', $task->id)->first();

        if (! $reminder) {
            return response()->json([
                'message' => 'Belum ada reminder untuk tugas ini.',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'data' => $reminder,
        ], 200);
    }

    /**
     * Hapus / nonaktifkan reminder dari sebuah tugas.
     */
    public function destroy(Task $task): JsonResponse
    {
        $deleted = TaskReminder::where('task_id', $task->id)->delete();

        if (! $deleted) {
            return response()->json([
                'message' => 'Reminder tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'message' => 'Reminder berhasil dihapus.',
        ], 200);
    }

    /**
     * Helper perhitungan waktu_kirim.
     */
    private function calculateReminderTime(string $tipeOffset, $deadline, ?string $customTime): Carbon
    {
        if ($tipeOffset === 'custom') {
            return Carbon::parse($customTime);
        }

        $deadlineCarbon = Carbon::parse($deadline);

        return match ($tipeOffset) {
            'h-1'   => $deadlineCarbon->copy()->subDay(),
            '3_jam' => $deadlineCarbon->copy()->subHours(3),
            '1_jam' => $deadlineCarbon->copy()->subHour(),
        };
    }
}
