<?php

namespace Tests\Feature;

use App\Enums\UrgencyLevel;
use App\Models\Concerns\HasUrgencyScopes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UrgencyScopesTest extends TestCase
{
    private const TABLE = 'urgency_scopes_test_tasks';

    protected function setUp(): void
    {
        parent::setUp();

        // Tabel sementara, supaya tes tidak bergantung pada tabel tasks milik Orang 1.
        Schema::create(self::TABLE, function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('urgency_level')->default('medium');
            $table->dateTime('deadline')->nullable();
        });

        $this->taskQuery()->insert([
            ['judul' => 'rendah-dekat',  'urgency_level' => 'low',    'deadline' => '2026-12-21 08:00:00'],
            ['judul' => 'tinggi-jauh',   'urgency_level' => 'high',   'deadline' => '2026-12-30 08:00:00'],
            ['judul' => 'sedang-kosong', 'urgency_level' => 'medium', 'deadline' => null],
            ['judul' => 'tinggi-dekat',  'urgency_level' => 'high',   'deadline' => '2026-12-22 08:00:00'],
            ['judul' => 'sedang-dekat',  'urgency_level' => 'medium', 'deadline' => '2026-12-23 08:00:00'],
        ]);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists(self::TABLE);
        parent::tearDown();
    }

    /** Query dari model sementara yang memakai trait HasUrgencyScopes. */
    private function taskQuery(): Builder
    {
        $model = new class extends Model {
            use HasUrgencyScopes;

            protected $table = 'urgency_scopes_test_tasks';
            public $timestamps = false;
        };

        return $model->newQuery();
    }

    public function test_urut_berdasarkan_urgensi_lalu_deadline_terdekat(): void
    {
        $judul = $this->taskQuery()->orderByUrgency()->pluck('judul')->all();

        $this->assertSame(
            ['tinggi-dekat', 'tinggi-jauh', 'sedang-dekat', 'sedang-kosong', 'rendah-dekat'],
            $judul
        );
    }

    public function test_filter_satu_level(): void
    {
        $this->assertSame(2, $this->taskQuery()->filterUrgency('high')->count());
        $this->assertSame(1, $this->taskQuery()->filterUrgency(UrgencyLevel::Low)->count());
    }

    public function test_filter_kosong_atau_tidak_dikenal_mengembalikan_semua(): void
    {
        $this->assertSame(5, $this->taskQuery()->filterUrgency(null)->count());
        $this->assertSame(5, $this->taskQuery()->filterUrgency('ngawur')->count());
    }

    public function test_filter_dan_sorting_bisa_digabung(): void
    {
        $judul = $this->taskQuery()->filterUrgency('medium')->orderByUrgency()->pluck('judul')->all();

        $this->assertSame(['sedang-dekat', 'sedang-kosong'], $judul);
    }
}
