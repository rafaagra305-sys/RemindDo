<?php

namespace Tests\Feature;

use App\Services\DashboardStats;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DashboardStatsTest extends TestCase
{
    private const TABLE = 'dashboard_stats_test_tasks';

    protected function setUp(): void
    {
        parent::setUp();

        // Tabel sementara, supaya tes tidak bergantung pada tabel tasks milik Orang 1.
        Schema::create(self::TABLE, function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('judul');
            $table->string('status')->default('To Do');
            $table->string('urgency_level')->default('medium');
            $table->dateTime('deadline')->nullable();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists(self::TABLE);
        parent::tearDown();
    }

    private function taskQuery(): Builder
    {
        $model = new class extends Model {
            protected $table = 'dashboard_stats_test_tasks';
            public $timestamps = false;
        };

        return $model->newQuery();
    }

    public function test_ringkasan_menghitung_total_selesai_overdue_dan_per_urgensi(): void
    {
        $now = Carbon::parse('2026-12-20 10:00:00');

        $this->taskQuery()->insert([
            // overdue: belum selesai dan deadline sudah lewat
            ['user_id' => 1, 'judul' => 'a', 'status' => 'To Do',       'urgency_level' => 'high',   'deadline' => '2026-12-19 08:00:00'],
            ['user_id' => 1, 'judul' => 'b', 'status' => 'In Progress', 'urgency_level' => 'high',   'deadline' => '2026-12-20 09:59:00'],
            // selesai walau deadline lewat: bukan overdue
            ['user_id' => 1, 'judul' => 'c', 'status' => 'Done',        'urgency_level' => 'medium', 'deadline' => '2026-12-18 08:00:00'],
            // belum lewat deadline
            ['user_id' => 1, 'judul' => 'd', 'status' => 'To Do',       'urgency_level' => 'low',    'deadline' => '2026-12-25 08:00:00'],
            // tanpa deadline
            ['user_id' => 1, 'judul' => 'e', 'status' => 'To Do',       'urgency_level' => 'medium', 'deadline' => null],
            // milik user lain: tidak boleh ikut dihitung
            ['user_id' => 2, 'judul' => 'f', 'status' => 'To Do',       'urgency_level' => 'low',    'deadline' => '2026-12-01 08:00:00'],
        ]);

        $stats = (new DashboardStats())->summary($this->taskQuery()->where('user_id', 1), $now);

        $this->assertSame([
            'total' => 5,
            'selesai' => 1,
            'aktif' => 4,
            'overdue' => 2,
            'per_urgensi' => ['high' => 2, 'medium' => 2, 'low' => 1],
        ], $stats);
    }

    public function test_tanpa_tugas_semua_nol(): void
    {
        $stats = (new DashboardStats())->summary($this->taskQuery());

        $this->assertSame([
            'total' => 0,
            'selesai' => 0,
            'aktif' => 0,
            'overdue' => 0,
            'per_urgensi' => ['high' => 0, 'medium' => 0, 'low' => 0],
        ], $stats);
    }
}
