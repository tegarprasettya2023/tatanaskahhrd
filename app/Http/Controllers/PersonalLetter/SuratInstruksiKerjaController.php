<?php

namespace App\Http\Controllers\PersonalLetter;

use App\Http\Controllers\Controller;
use App\Models\PersonalLetterInstruksiKerja;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SuratInstruksiKerjaController extends Controller
{
    // ─── Index ─────────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $query = PersonalLetterInstruksiKerja::with('user')->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $query->search($request->search);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('tanggal_terbit', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('tanggal_terbit', '<=', $request->date_to);
        }

        $data = $query->paginate(10)->withQueryString();

        $totalCount   = PersonalLetterInstruksiKerja::count();
        $monthlyCount = PersonalLetterInstruksiKerja::whereMonth('created_at', date('m'))->count();
        $weeklyCount  = PersonalLetterInstruksiKerja::whereBetween('created_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek(),
        ])->count();
        $todayCount   = PersonalLetterInstruksiKerja::whereDate('created_at', today())->count();

        $title         = 'IK';
        $icon          = 'bx-file-blank';
        $createRoute   = route('transaction.personal.ik.create');
        $previewRoute  = 'transaction.personal.ik.preview';
        $downloadRoute = 'transaction.personal.ik.download';
        $editRoute     = 'transaction.personal.ik.edit';
        $deleteRoute   = 'transaction.personal.ik.destroy';

        return view('pages.transaction.personal.template-index', compact(
            'data', 'title', 'icon', 'totalCount', 'monthlyCount',
            'weeklyCount', 'todayCount', 'createRoute', 'previewRoute',
            'downloadRoute', 'editRoute', 'deleteRoute'
        ));
    }

    // ─── Create ────────────────────────────────────────────────────────────────

    public function create()
    {
        return view('pages.transaction.personal.templates.ik.create');
    }

    // ─── Store ─────────────────────────────────────────────────────────────────

    public function store(Request $request)
    {
        $request->validate([
            'logo_kiri'      => 'required|in:klinik,lab,pt',
            'logo_kanan'     => 'required|in:klinik,lab,pt',
            'kop_type'       => 'required|in:klinik,lab,pt',
            'judul_ik'       => 'required|string',
            'no_dokumen'     => 'required|string',
            'tanggal_terbit' => 'required|date',
        ]);

        $data = $request->except(['_token', 'tabel_5_2_3_4', 'tabel_5_5_6', 'rekaman_historis']);

        $data['tabel_5_2_3_4']    = $request->input('tabel_5_2_3_4', []);
        $data['tabel_5_5_6']      = $request->input('tabel_5_5_6', []);
        $data['rekaman_historis'] = $request->input('rekaman_historis', []);

        $data['nomor']       = $request->no_dokumen;
        $data['letter_date'] = $request->tanggal_terbit;

        $ik = PersonalLetterInstruksiKerja::create($data);

        $this->generatePdf($ik);

        return redirect()->route('transaction.personal.index')
            ->with('success', 'IK berhasil dibuat!');
    }

    // ─── Show ──────────────────────────────────────────────────────────────────

    public function show($id)
    {
        $data = PersonalLetterInstruksiKerja::findOrFail($id);
        return view('pages.transaction.personal.templates.ik.show', compact('data'));
    }

    // ─── Edit ──────────────────────────────────────────────────────────────────

    public function edit($id)
    {
        $data = PersonalLetterInstruksiKerja::findOrFail($id);
        return view('pages.transaction.personal.templates.ik.edit', compact('data'));
    }

    // ─── Update ────────────────────────────────────────────────────────────────

    public function update(Request $request, $id)
    {
        $ik = PersonalLetterInstruksiKerja::findOrFail($id);

        $request->validate([
            'logo_kiri'      => 'required|in:klinik,lab,pt',
            'logo_kanan'     => 'required|in:klinik,lab,pt',
            'kop_type'       => 'required|in:klinik,lab,pt',
            'judul_ik'       => 'required|string',
            'no_dokumen'     => 'required|string',
            'tanggal_terbit' => 'required|date',
        ]);

        $data = $request->except(['_token', '_method', 'tabel_5_2_3_4', 'tabel_5_5_6', 'rekaman_historis']);

        $data['tabel_5_2_3_4']    = $request->input('tabel_5_2_3_4', []);
        $data['tabel_5_5_6']      = $request->input('tabel_5_5_6', []);
        $data['rekaman_historis'] = $request->input('rekaman_historis', []);

        $data['nomor']       = $request->no_dokumen;
        $data['letter_date'] = $request->tanggal_terbit;

        $ik->update($data);

        $this->generatePdf($ik);

        return redirect()->route('transaction.personal.index')
            ->with('success', 'IK berhasil diperbarui!');
    }

    // ─── Destroy ───────────────────────────────────────────────────────────────

    public function destroy($id)
    {
        $ik = PersonalLetterInstruksiKerja::findOrFail($id);

        if ($ik->generated_file && file_exists(public_path($ik->generated_file))) {
            unlink(public_path($ik->generated_file));
        }

        $ik->delete();

        return redirect()->route('transaction.personal.index')
            ->with('success', 'IK berhasil dihapus!');
    }

    // ─── Preview ───────────────────────────────────────────────────────────────

    public function preview($id)
    {
        $ik  = PersonalLetterInstruksiKerja::findOrFail($id);
        $pdf = $this->createPdf($ik);

        $safeFilename = Str::slug($ik->no_dokumen, '-');
        return $pdf->stream('IK_' . $safeFilename . '.pdf');
    }

    // ─── Download ──────────────────────────────────────────────────────────────

    public function download($id)
    {
        $ik  = PersonalLetterInstruksiKerja::findOrFail($id);
        $pdf = $this->createPdf($ik);

        $safeFilename = Str::slug($ik->no_dokumen, '-');
        return $pdf->download('IK_' . $safeFilename . '.pdf');
    }

    // ─── Helpers ───────────────────────────────────────────────────────────────

    private function generatePdf(PersonalLetterInstruksiKerja $ik): void
    {
        $pdf = $this->createPdf($ik);

        $safeFilename = Str::slug($ik->no_dokumen, '-');
        $filename     = 'ik_' . $safeFilename . '_' . time() . '_' . $ik->id . '.pdf';
        $path         = 'uploads/pdf/' . $filename;

        if (!file_exists(public_path('uploads/pdf'))) {
            mkdir(public_path('uploads/pdf'), 0777, true);
        }

        $pdf->save(public_path($path));

        $ik->update(['generated_file' => $path]);
    }

    private function createPdf(PersonalLetterInstruksiKerja $ik)
    {
        $pdf = Pdf::loadView('pages.pdf.personal.surat_ik', compact('ik'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf;
    }
}