<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use App\Models\Presence;
use App\Models\PresenceDetail;
use App\DataTables\PresencesDataTable;

class PresenceController extends Controller
{
    /**
     * TAMPILKAN DAFTAR ABSENSI
     */
    public function index(PresencesDataTable $dataTable)
    {
        // Mengambil semua data absensi agar tidak error "Undefined variable $presences"
        $presences = Presence::latest()->get(); 
        
        return $dataTable->render('pages.presence.index', compact('presences'));
    }

    /**
     * EXPORT PDF
     */
    public function exportPdf(string $id)
    {
        $presence = Presence::findOrFail($id);
        $presenceDetails = PresenceDetail::where('presence_id', $id)->get();
        
        $pdf = Pdf::setOptions(['isRemoteEnabled' => true])
            ->loadView('pages.presence.detail.export-pdf', compact('presence', 'presenceDetails'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream("{$presence->nama_kegiatan}.pdf", ['Attachment' => 0]);
    }

    public function create()
    {
        return view('pages.presence.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required',
            'tgl_kegiatan'  => 'required',
            'waktu_mulai'   => 'required',
        ]);

        $presence = new Presence();
        $presence->nama_kegiatan = $request->nama_kegiatan;
        $presence->slug = Str::slug($request->nama_kegiatan);
        // Menggabungkan tanggal dan waktu
        $presence->tgl_kegiatan = $request->tgl_kegiatan . ' ' . $request->waktu_mulai;
        $presence->save();

        return redirect()->route('presence.index')->with('success', 'Data berhasil disimpan!');
    }

    public function show(string $id)
    {
        $presence = Presence::findOrFail($id);
        $presenceDetails = PresenceDetail::where('presence_id', $id)->get();
        return view('pages.presence.detail.index', compact('presence', 'presenceDetails'));
    }

    public function edit(string $id)
    {
        $presence = Presence::findOrFail($id);
        return view('pages.presence.edit', compact('presence'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_kegiatan' => 'required',
            'tgl_kegiatan'  => 'required',
            'waktu_mulai'   => 'required',
        ]);

        $presence = Presence::findOrFail($id);
        $presence->nama_kegiatan = $request->nama_kegiatan;
        $presence->slug = Str::slug($request->nama_kegiatan);
        $presence->tgl_kegiatan = $request->tgl_kegiatan . ' ' . $request->waktu_mulai;
        $presence->save();

        return redirect()->route('presence.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        Presence::destroy($id);
        return redirect()->route('presence.index')->with('success', 'Data berhasil dihapus!');
    }
}