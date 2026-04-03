@extends('layouts.admin')

@section('title', 'Kelola Member')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Kelola Member</h1>
    <button onclick="openModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">+ Tambah Member</button>
</div>

@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
@endif

<div class="overflow-x-auto">
    <table class="min-w-full bg-white rounded-lg overflow-hidden">
        <thead class="bg-gray-100">
             <tr>
                <th class="px-6 py-3 text-left">No</th>
                <th class="px-6 py-3 text-left">Nama Member</th>
                <th class="px-6 py-3 text-left">No HP</th>
                <th class="px-6 py-3 text-left">Status</th>
                <th class="px-6 py-3 text-left">Aksi</th>
             </tr>
        </thead>
        <tbody>
            @foreach($members as $index => $member)
            <tr class="border-b">
                <td class="px-6 py-3">{{ $index + 1 }}</td>
                <td class="px-6 py-3">{{ $member->nama_member }}</td>
                <td class="px-6 py-3">{{ $member->no_hp }}</td>
                <td class="px-6 py-3">
                    @php
                        $transaksiAktif = $member->transaksis->where('status_member', 'aktif')->where('tgl_akhir', '>=', now())->first();
                    @endphp
                    @if($transaksiAktif)
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Aktif</span>
                    @else
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Nonaktif</span>
                    @endif
                </td>
                <td class="px-6 py-3">
                    <button onclick="editMember({{ $member->id }}, '{{ $member->nama_member }}', '{{ $member->no_hp }}')" class="bg-yellow-500 text-white px-3 py-1 rounded">Edit</button>
                    <form action="{{ route('admin.membership.member.destroy', $member->id) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded" onclick="return confirm('Yakin hapus member ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Tambah/Edit Member -->
<div id="modal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-96">
        <h3 id="modalTitle" class="text-xl font-bold mb-4">Tambah Member</h3>
        <form id="memberForm" method="POST">
            @csrf
            <input type="hidden" id="method" name="_method" value="POST">
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Nama Member</label>
                <input type="text" name="nama_member" id="nama_member" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">No HP</label>
                <input type="text" name="no_hp" id="no_hp" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()" class="bg-gray-400 text-white px-4 py-2 rounded">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('modal').classList.remove('hidden');
        document.getElementById('modalTitle').innerText = 'Tambah Member';
        document.getElementById('memberForm').action = "{{ route('admin.membership.member.store') }}";
        document.getElementById('method').value = 'POST';
        document.getElementById('nama_member').value = '';
        document.getElementById('no_hp').value = '';
    }
    function editMember(id, nama, no_hp) {
        document.getElementById('modal').classList.remove('hidden');
        document.getElementById('modalTitle').innerText = 'Edit Member';
        document.getElementById('memberForm').action = "/admin/membership/member/" + id;
        document.getElementById('method').value = 'PUT';
        document.getElementById('nama_member').value = nama;
        document.getElementById('no_hp').value = no_hp;
    }
    function closeModal() {
        document.getElementById('modal').classList.add('hidden');
    }
</script>
@endsection