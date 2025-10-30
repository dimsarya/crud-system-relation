<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
// Import Rule class untuk validasi unik
use Illuminate\Validation\Rule; 

class MenuController extends Controller
{
    // View Menu
    public function index(){
        // Mengubah .with('sekolahs') menjadi .with('sekolah') karena relasi sekarang belongsTo (singular)
        $menus = Menu::with('sekolah')->get(); 
        $sekolahs = Sekolah::all(); // Diperlukan untuk dropdown

        return view('menu', compact('menus', 'sekolahs'));
    }

    // Add Menu
    public function store(Request $request){
        
        $validateData = $request->validate([
            'tanggal' => [
                'required', 
                'date', 
                // PERBAIKAN: Menegakkan unik untuk pasangan sekolah_id dan tanggal.
                Rule::unique('menus')->where(fn ($query) => $query->where('sekolah_id', $request->sekolah_id))
            ],
            'menu' => 'required|string|max:20',
            // PERBAIKAN: Mengubah nama input dan validasi menjadi 'sekolah_id' (single ID)
            'sekolah_id' => 'required|exists:sekolahs,id', 
        ]);

        DB::beginTransaction();
        try{
            // Data yang tervalidasi ($validateData) sekarang berisi 'sekolah_id', cocok dengan kolom DB dan Model
            $menus = Menu::create($validateData); 

            DB::commit();
            return redirect()->route('menu')->with('success', 'Menu berhasil ditambahkan.');
        }catch(\Exception $e){
            DB::rollBack();
            return back()->with('error', 'Menu tidak dapat ditambahkan! Detail Error: ' . $e->getMessage());
        }
    }

    // Update Menu
    public function update(Request $request, $id){
        $menus = Menu::findOrFail($id);

        $validateData = $request->validate([
            // PERBAIKAN: Menegakkan unik saat update, mengabaikan record saat ini ($menus->id)
            'tanggal' => [
                'required', 
                'date',
                Rule::unique('menus')->where(fn ($query) => $query->where('sekolah_id', $request->sekolah_id))->ignore($menus->id),
            ],
            'menu' => 'required|string|max:20',
            // PERBAIKAN: Mengubah nama input dan validasi menjadi 'sekolah_id'
            'sekolah_id' => 'required|exists:sekolahs,id', 
        ]);

        DB::beginTransaction();
        try{
            $menus->update($validateData);
            
            DB::commit();

            return redirect()->route('menu')->with('success', 'Menu berhasil diperbarui.');
        }catch(\Exception $e){
             DB::rollBack();
             return redirect()->route('menu')->with('error', 'Menu tidak dapat diperbarui :' . $e->getMessage());
        }
    }

    // Delete Menu
    public function destroy($id){
        $menu = Menu::findOrFail($id);

        $menu->delete();

        return redirect()->route('menu')->with('success', 'Menu berhasil dihapus.');
    }

    // Delete Selcted
    public function deleteSelected(Request $request){
        $menuIds = $request->input('check', []);

        if(empty($menuIds)){
            return back()->with('error', 'Menu terpilih tidak ditemukan!');
        }

        DB::beginTransaction();
        try{
            // Cukup lakukan penghapusan langsung.
            $deleteCount = Menu::whereIn('id', $menuIds)->delete();

            DB::commit();
            return redirect()->route('menu')->with('success', $deleteCount . ' Menu Terpilih Berhasil Dihapus!');
        }catch(\Exception $e){
             DB::rollBack();
             return back()->with('error', 'Gagal menghapus menu terpilih! Detail Error: ' . $e->getMessage());
        }
    }
}
