<?php

namespace App\Http\Controllers;

use App\Models\Sekolah;
use App\Models\TeamMasak;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;


class SekolahController extends Controller
{
    // View Scholl
    public function index(){
        $sekolahs = Sekolah::with('teamMasaks')->get();
        $teamMasaks = TeamMasak::all();
        return view('sekolah', compact('sekolahs', 'teamMasaks'));
    }

    // Add Scholl
    public function store(Request $request){
        $validateData = $request->validate([
            'nama_sekolah' => 'required|string|max:50|unique:sekolahs,nama_sekolah',
            'is_active' => 'required|boolean',
            'team_masak_ids' => 'nullable|array',
            'team_masak_ids.*' => 'exists:team_masaks,id',
        ]) ;

        DB::beginTransaction();
        try {
            $sekolah = Sekolah::create($validateData);
    
            if(!empty($validateData['team_masak_ids'])) {
                $sekolah->teamMasaks()->sync($validateData['team_masak_ids']);
            }

            DB::commit();
    
            return redirect()->route('sekolah.store')->with('success', 'Sekolah berhasil ditambahkan!');
        } catch (\Exception $e){
            return redirect()->route('sekolah')->with('error', 'Gagal menambahkan sekolah: ' . $e->getMessage());
        }
    }

    // Update Scholl
    public function update(Request $request, $id){
        $sekolah = Sekolah::findOrFail($id);

        $validateData = $request->validate([
            'nama_sekolah' => [
                'sometimes',
                'string',
                'max:50',
                Rule::unique('sekolahs', 'nama_sekolah')->ignore($id),
            ],
            'is_active' => 'sometimes|boolean',
            'team_masak_ids' => 'nullable|array',
            'team_masak_ids.*' => 'exists:team_masaks,id',
        ]);

        
        DB::beginTransaction();
        try{
            $sekolah->update($validateData);

            if (array_key_exists('team_masak_ids', $validateData)) {
                $sekolah->teamMasaks()->sync($validateData['team_masak_ids'] ?? []);
            }

            DB::commit();

            return redirect()->route('sekolah')->with('success', 'Sekolah Berhasil Diperbarui!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui sekolah: ' . $e->getMessage());
        }

    }

    // Delete Scholl
    public function destroy($id){
        $sekolah = Sekolah::findOrFail($id);

        $sekolah->teamMasaks()->detach();

        $sekolah->delete();

        return redirect()->route('sekolah')->with('success', 'Sekolah Berhasil Dihapus');
    }

    // Delete Selected
    public function deleteSelected(Request $request){
        $sekolahIds = $request->input('check', []);

        if(empty($sekolahIds)){
            return back()->with('error', 'Tidak Ada Sekolah yang Terpilih!');
        }

        DB::beginTransaction();
        try {
            $sekolahs = Sekolah::whereIn('id', $sekolahIds)->get();
            $deleteCount = 0;
            
            foreach ($sekolahs as $sekolah) {
                $sekolah->teamMasaks()->detach(); // Detach relasi
                $sekolah->delete();
                $deleteCount++;
            }
            
            DB::commit();
            // Perbaikan: Redirect ke rute index.
            return redirect()->route('sekolah')->with('success', $deleteCount . ' Sekolah Terpilih Berhasil Dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus sekolah terpilih.');
        }
    }
}
