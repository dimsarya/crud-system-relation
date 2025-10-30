<?php

namespace App\Http\Controllers;

use App\Models\TeamMasak;
use App\Models\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class TeamMasakController extends Controller
{
    // Show Team
    public function index()
    {
        $team_masak = TeamMasak::with('sekolahs')->get();
        $sekolahs = Sekolah::all();
        return view('teammasak', compact('team_masak', 'sekolahs'));
    }

    // Add Team
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_team' => 'required|string|max:30|unique:team_masaks,nama_team',
            'sekolah_ids' => 'nullable|array',
            'sekolah_ids.*' => 'exists:sekolahs,id',
        ]);

        DB::beginTransaction();
        try{
            $team = TeamMasak::create($validatedData);
    
            if(!empty($validatedData['sekolah_ids'])){
                $team->sekolahs()->sync($validatedData['sekolah_ids']);
            }
    
            DB::commit();
            
            return redirect()->route('team.masak')->with('success', 'Team berhasil ditambahkan!');
        }catch(\Exception $e){
             return redirect()->route('team.masak')->with('error', 'Team tidak dapat ditambahkan :' . $e->getMessage());
        }
    }

    // Update Team
    public function update(Request $request, $id )
    {
        $team_masak = TeamMasak::findOrFail($id);

        $validatedData = $request->validate([
            'nama_team' => [
                'sometimes',
                'string',
                'max:30',
                Rule::unique('team_masaks', 'nama_team')->ignore($id),
            ],
            'sekolah_ids' => 'nullable|array',
            'sekolah_ids.*' => 'exists:sekolahS,id',
            
        ]);

        DB::beginTransaction();
        try{
            $team_masak->update($validatedData);

            if (array_key_exists('sekolah_ids', $validatedData)) {
                $team_masak->sekolahs()->sync($validatedData['sekolah_ids'] ?? []);
            }

            DB::commit();

             return redirect()->route('team.masak')->with('success', 'Team Masak Berhasil Diperbarui!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui team masak: ' . $e->getMessage());
        }

    }

    // Delete Team (Fixed Relasi Name)
    public function destroy($id)
    {
        $team_masak = TeamMasak::findOrFail($id);

        // Menghapus relasi Many-to-Many
        $team_masak->sekolahs()->detach();

        $team_masak->delete();

        return redirect()->route('team.masak')->with('success', 'Team Berhasil Dihapus');
    }

    // Delete Selected 
    public function deleteSelected(Request $request)
    {
        $team_masakIds = $request->input('check', []);

        if(empty($team_masakIds))
        {
            return back() -> with('error', 'Tidak Ada Team Terpilih untuk Dihapus!');
        }

        DB::beginTransaction();
        try {
            $teamsToDelete = TeamMasak::whereIn('id', $team_masakIds)->get();
            $deleteCount = 0;
            
            foreach ($teamsToDelete as $team) {
                $team->sekolahs()->detach(); 
                $team->delete();
                $deleteCount++;
            }
            
            DB::commit();
            return redirect()->route('team.masak')->with('success', $deleteCount . ' Team Masak Terpilih Berhasil Dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            // Tampilkan pesan error lengkap dari exception untuk debugging
            return back()->with('error', 'Gagal menghapus team masak terpilih. Detail: ' . $e->getMessage());
        }
    }
}
