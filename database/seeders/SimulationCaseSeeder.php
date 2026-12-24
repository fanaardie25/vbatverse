<?php

namespace Database\Seeders;

use App\Models\Lesson;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SimulationCaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }
        DB::transaction(function () {
            $lesson = Lesson::where('title', 'Contoh · Satu perubahan')->where('kind', 'text')->where('position', 1)
                ->whereHas('chapter', fn ($q) => $q->where('title', 'Contoh · Menguji dugaan')
                    ->whereHas('course', fn ($course) => $course->where('slug', 'contoh-diagnosis-dasar')->where('title', 'Contoh · Diagnosis dasar')))
                ->lockForUpdate()->first();
            if (! $lesson || $lesson->simulationCases()->exists()) {
                return;
            }
            $case = $lesson->simulationCases()->create([
                'title' => 'Contoh · Misi 01 — HP nggak bisa dicas',
                'complaint' => 'Dari tadi dicolok, baterainya nggak nambah, Bang.',
                'initial_conditions' => 'Ponsel, kabel, dan adaptor kering, tidak panas, tanpa tanda kerusakan fisik. Stopkontak berfungsi. Kabel pembanding kompatibel dan sudah teruji.',
                'hidden_facts' => 'Kabel pelanggan bermasalah.',
                'required_evidence' => ['cable_only'],
            ]);
            $items = [
                ['accessories', 'question', 'Aksesori apa saja yang sudah dicoba?', 'Saya baru coba pakai kabel yang ini.', null, null, false],
                ['cable', 'action', 'Ganti kabel saja dengan kabel pembanding.', 'Indikator pengisian muncul dan persentase baterai naik setelah beberapa menit simulasi.', null, 'cable_only', false],
                ['both', 'action', 'Ganti kabel dan adaptor sekaligus.', 'Pengisian berhasil.', 'Gimana cara tahu aksesori mana yang bermasalah?', null, false],
                ['port', 'action', 'Langsung ganti port.', 'Periksa aksesori terlebih dahulu.', 'Bukti apa yang mengarah ke port?', null, false],
                ['original_cable', 'diagnosis', 'Kabel awal paling mungkin bermasalah.', null, null, null, true],
                ['adapter', 'diagnosis', 'Adaptor awal pasti bermasalah.', null, null, null, false],
            ];
            foreach ($items as $i => $item) {
                $case->choices()->create(array_combine(['code', 'kind', 'label', 'outcome', 'hint', 'evidence_code', 'is_correct'], $item) + ['position' => $i + 1]);
            }
        });
    }
}
