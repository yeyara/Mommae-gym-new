<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paket;
use App\Models\Member;
use App\LogActivity;

class MembershipController extends Controller
{
    use LogActivity;
    
    // ==================== PAKET ====================
    public function paketIndex()
    {
        $pakets = Paket::all();
        return view('admin.membership.paket', compact('pakets'));
    }
    
    public function paketStore(Request $request)
    {
        $request->validate([
            'nama_paket' => 'required',
            'durasi_hari' => 'required|integer',
            'harga' => 'required|numeric',
        ]);
        
        $paket = Paket::create($request->all());
        $this->logActivity('create_paket', 'Menambahkan paket baru: ' . $paket->nama_paket . ' (Durasi: ' . $paket->durasi_hari . ' hari, Harga: Rp ' . number_format($paket->harga, 0, ',', '.') . ')');
        
        return redirect()->route('admin.membership.paket')->with('success', 'Paket berhasil ditambahkan');
    }
    
    public function paketUpdate(Request $request, $id)
    {
        $paket = Paket::findOrFail($id);
        $oldNama = $paket->nama_paket;
        $oldHarga = $paket->harga;
        $oldDurasi = $paket->durasi_hari;
        
        $paket->update($request->all());
        
        $changes = [];
        if ($oldNama != $paket->nama_paket) $changes[] = 'nama: ' . $oldNama . ' → ' . $paket->nama_paket;
        if ($oldDurasi != $paket->durasi_hari) $changes[] = 'durasi: ' . $oldDurasi . ' → ' . $paket->durasi_hari . ' hari';
        if ($oldHarga != $paket->harga) $changes[] = 'harga: Rp ' . number_format($oldHarga, 0, ',', '.') . ' → Rp ' . number_format($paket->harga, 0, ',', '.');
        
        $this->logActivity('update_paket', 'Mengupdate paket: ' . $paket->nama_paket . ' (' . implode(', ', $changes) . ')');
        
        return redirect()->route('admin.membership.paket')->with('success', 'Paket berhasil diupdate');
    }
    
    public function paketDestroy($id)
    {
        $paket = Paket::findOrFail($id);
        $this->logActivity('delete_paket', 'Menghapus paket: ' . $paket->nama_paket . ' (Durasi: ' . $paket->durasi_hari . ' hari, Harga: Rp ' . number_format($paket->harga, 0, ',', '.') . ')');
        $paket->delete();
        
        return redirect()->route('admin.membership.paket')->with('success', 'Paket berhasil dihapus');
    }
    
    // ==================== MEMBER ====================
    public function memberIndex()
    {
        $members = Member::with('transaksis')->latest()->get();
        return view('admin.membership.member', compact('members'));
    }
    
    public function memberStore(Request $request)
    {
        $request->validate([
            'nama_member' => 'required',
            'no_hp' => 'required|unique:members',
        ]);
        
        $member = Member::create($request->all());
        $this->logActivity('create_member', 'Menambahkan member baru: ' . $member->nama_member . ' (No HP: ' . $member->no_hp . ')');
        
        return redirect()->route('admin.membership.member')->with('success', 'Member berhasil ditambahkan');
    }
    
    public function memberUpdate(Request $request, $id)
    {
        $member = Member::findOrFail($id);
        $oldNama = $member->nama_member;
        $oldHp = $member->no_hp;
        
        $member->update($request->all());
        
        $changes = [];
        if ($oldNama != $member->nama_member) $changes[] = 'nama: ' . $oldNama . ' → ' . $member->nama_member;
        if ($oldHp != $member->no_hp) $changes[] = 'No HP: ' . $oldHp . ' → ' . $member->no_hp;
        
        $this->logActivity('update_member', 'Mengupdate data member: ' . $member->nama_member . ' (' . implode(', ', $changes) . ')');
        
        return redirect()->route('admin.membership.member')->with('success', 'Member berhasil diupdate');
    }
    
    public function memberDestroy($id)
    {
        $member = Member::findOrFail($id);
        $this->logActivity('delete_member', 'Menghapus member: ' . $member->nama_member . ' (No HP: ' . $member->no_hp . ')');
        $member->delete();
        
        return redirect()->route('admin.membership.member')->with('success', 'Member berhasil dihapus');
    }

    public function toggleStatus($id)
    {
        $paket = Paket::findOrFail($id);
        $oldStatus = $paket->is_active ?? true;
        $newStatus = !$oldStatus;
        
        $paket->is_active = $newStatus;
        $paket->save();
        
        $this->logActivity('toggle_paket', 'Mengubah status paket: ' . $paket->nama_paket . ' dari ' . ($oldStatus ? 'Aktif' : 'Nonaktif') . ' menjadi ' . ($newStatus ? 'Aktif' : 'Nonaktif'));
        
        return response()->json(['success' => true]);
    }

    
}