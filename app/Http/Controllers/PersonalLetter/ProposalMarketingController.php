<?php

namespace App\Http\Controllers\PersonalLetter;

use App\Http\Controllers\Controller;
use App\Models\PersonalLetterProposalMarketing;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ProposalMarketingController extends Controller
{
    public function index(Request $request)
    {
        $query = PersonalLetterProposalMarketing::with('user')->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $query->search($request->search);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('tanggal', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('tanggal', '<=', $request->date_to);
        }

        $data = $query->paginate(10)->withQueryString();

        $totalCount   = PersonalLetterProposalMarketing::count();
        $monthlyCount = PersonalLetterProposalMarketing::whereMonth('created_at', date('m'))->count();
        $weeklyCount  = PersonalLetterProposalMarketing::whereBetween('created_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek(),
        ])->count();
        $todayCount   = PersonalLetterProposalMarketing::whereDate('created_at', today())->count();

        $title         = 'Proposal Marketing CSR';
        $icon          = 'bx-file-blank';
        $createRoute   = route('transaction.personal.proposalmarketing.create');
        $previewRoute  = 'transaction.personal.proposalmarketing.preview';
        $downloadRoute = 'transaction.personal.proposalmarketing.download';
        $editRoute     = 'transaction.personal.proposalmarketing.edit';
        $deleteRoute   = 'transaction.personal.proposalmarketing.destroy';

        return view('pages.transaction.personal.template-index', compact(
            'data', 'title', 'icon', 'totalCount', 'monthlyCount',
            'weeklyCount', 'todayCount', 'createRoute', 'previewRoute',
            'downloadRoute', 'editRoute', 'deleteRoute'
        ));
    }

    public function create()
    {
        return view('pages.transaction.personal.templates.proposalmarketing.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kop_type'    => 'required|in:klinik,lab,pt',
            'nomor'       => 'required|string',
            'perihal'     => 'required|string',
            'nama_tujuan' => 'required|string',
            'tanggal'     => 'required|date',
            'ttd_pic'     => 'nullable|string',
            'ttd_spv'     => 'nullable|string',
        ]);

        $data = $request->except([
            '_token', 'lampiran_tambahan', 'lampiran_definisi', 'lampiran_paket',
            'lampiran_definisi_header_color',
        ]);

        $data['lampiran_tambahan'] = $request->input('lampiran_tambahan', []);
        $data['lampiran_definisi'] = $this->buildLampiranDefinisi($request);
        $data['lampiran_paket']    = $this->buildLampiranPaket($request);
        $data['letter_date']       = $request->tanggal;

        $pm = PersonalLetterProposalMarketing::create($data);
        $this->generatePdf($pm);

        return redirect()->route('transaction.personal.index')
            ->with('success', 'Proposal Marketing CSR berhasil dibuat!');
    }

    public function show($id)
    {
        $data = PersonalLetterProposalMarketing::findOrFail($id);
        return view('pages.transaction.personal.templates.proposalmarketing.show', compact('data'));
    }

    public function edit($id)
    {
        $data = PersonalLetterProposalMarketing::findOrFail($id);
        return view('pages.transaction.personal.templates.proposalmarketing.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $pm = PersonalLetterProposalMarketing::findOrFail($id);

        $request->validate([
            'kop_type'    => 'required|in:klinik,lab,pt',
            'nomor'       => 'required|string',
            'perihal'     => 'required|string',
            'nama_tujuan' => 'required|string',
            'tanggal'     => 'required|date',
            'ttd_pic'     => 'nullable|string',
            'ttd_spv'     => 'nullable|string',
        ]);

        $data = $request->except([
            '_token', '_method', 'lampiran_tambahan', 'lampiran_definisi', 'lampiran_paket',
            'lampiran_definisi_header_color',
        ]);

        $data['lampiran_tambahan'] = $request->input('lampiran_tambahan', []);
        $data['lampiran_definisi'] = $this->buildLampiranDefinisi($request);
        $data['lampiran_paket']    = $this->buildLampiranPaket($request);
        $data['letter_date']       = $request->tanggal;

        // Pertahankan TTD lama jika user tidak menggambar ulang
        if (empty($data['ttd_pic'])) {
            unset($data['ttd_pic']);
        }
        if (empty($data['ttd_spv'])) {
            unset($data['ttd_spv']);
        }

        $pm->update($data);
        $this->generatePdf($pm);

        return redirect()->route('transaction.personal.index')
            ->with('success', 'Proposal Marketing CSR berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pm = PersonalLetterProposalMarketing::findOrFail($id);

        if ($pm->generated_file && file_exists(public_path($pm->generated_file))) {
            unlink(public_path($pm->generated_file));
        }

        $pm->delete();

        return redirect()->route('transaction.personal.index')
            ->with('success', 'Proposal Marketing CSR berhasil dihapus!');
    }

    public function preview($id)
    {
        $pm  = PersonalLetterProposalMarketing::findOrFail($id);
        $pdf = $this->createPdf($pm);

        $safeFilename = Str::slug($pm->nomor ?? 'proposal-csr', '-');
        return $pdf->stream('ProposalMarketingCSR_' . $safeFilename . '.pdf');
    }

    public function download($id)
    {
        $pm  = PersonalLetterProposalMarketing::findOrFail($id);
        $pdf = $this->createPdf($pm);

        $safeFilename = Str::slug($pm->nomor ?? 'proposal-csr', '-');
        return $pdf->download('ProposalMarketingCSR_' . $safeFilename . '.pdf');
    }

    // ─── Helpers ───────────────────────────────────────────────────────────────

    /**
     * Bentuk array lampiran_definisi: [{jenis, definisi, fungsi, merge_above, header_color}, ...]
     * header_color diambil dari field terpisah lampiran_definisi_header_color (berlaku untuk seluruh tabel).
     * Baris yang sama sekali kosong (semua field) diabaikan.
     */
    private function buildLampiranDefinisi(Request $request): array
    {
        $rows        = $request->input('lampiran_definisi', []);
        $headerColor = trim($request->input('lampiran_definisi_header_color', '#d3d3d3'));
        $result      = [];

        foreach ($rows as $row) {
            $jenis    = trim($row['jenis'] ?? '');
            $definisi = trim($row['definisi'] ?? '');
            $fungsi   = trim($row['fungsi'] ?? '');

            if ($jenis === '' && $definisi === '' && $fungsi === '') {
                continue;
            }

            $result[] = [
                'jenis'        => $jenis,
                'definisi'     => $definisi,
                'fungsi'       => $fungsi,
                'merge_above'  => !empty($row['merge_above']),
                'header_color' => $headerColor,
            ];
        }

        return $result;
    }

    /**
     * Bentuk array lampiran_paket: [{nama_paket, rate_min, rate_max, harga, header_color, items[]}, ...]
     * items diambil dari textarea (satu nama pemeriksaan per baris).
     * Paket tanpa nama & tanpa item diabaikan.
     */
    private function buildLampiranPaket(Request $request): array
    {
        $pakets = $request->input('lampiran_paket', []);
        $result = [];

        foreach ($pakets as $p) {
            $namaPaket = trim($p['nama_paket'] ?? '');
            $itemsRaw  = trim($p['items'] ?? '');

            if ($namaPaket === '' && $itemsRaw === '') {
                continue;
            }

            $items = array_values(array_filter(
                array_map('trim', preg_split('/\r\n|\r|\n/', $itemsRaw))
            ));

            $result[] = [
                'nama_paket'   => $namaPaket,
                'rate_min'     => trim($p['rate_min'] ?? ''),
                'rate_max'     => trim($p['rate_max'] ?? ''),
                'harga'        => trim($p['harga'] ?? ''),
                'header_color' => trim($p['header_color'] ?? '#d3d3d3'),
                'items'        => $items,
            ];
        }

        return $result;
    }

    private function generatePdf(PersonalLetterProposalMarketing $pm): void
    {
        $pdf = $this->createPdf($pm);

        $safeFilename = Str::slug($pm->nomor ?? 'proposal-csr', '-');
        $filename     = 'pmcsr_' . $safeFilename . '_' . time() . '_' . $pm->id . '.pdf';
        $path         = 'uploads/pdf/' . $filename;

        if (!file_exists(public_path('uploads/pdf'))) {
            mkdir(public_path('uploads/pdf'), 0777, true);
        }

        $pdf->save(public_path($path));
        $pm->update(['generated_file' => $path]);
    }

    private function createPdf(PersonalLetterProposalMarketing $pm)
    {
        $pdf = Pdf::loadView('pages.pdf.personal.proposalmarketing', compact('pm'));
        $pdf->setPaper('A4', 'portrait');
        return $pdf;
    }
}