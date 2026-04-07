@extends('layouts.kasir')

@section('title', 'Check-in Member')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Check-in Member</h1>
    </div>
    <div class="bg-white px-6 py-3 rounded-lg shadow-sm">
        <p class="text-gray-600 font-medium">{{ now()->format('l, d F Y') }}</p>
    </div>
</div>

<!-- Tabel Daftar Member -->
<div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);">
    <h3 style="font-size: 20px; font-weight: 600; color: #1f2937; margin: 0 0 20px 0;">Daftar Member</h3>
    
    <!-- Search Box -->
    <div style="margin-bottom: 20px;">
        <input type="text" id="searchMember" 
               style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px;"
               placeholder="Cari member berdasarkan nama atau no HP...">
    </div>
    
    <!-- Table -->
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead style="background-color: #f9fafb; border-bottom: 2px solid #e5e7eb;">
                <tr>
                    <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280;">No</th>
                    <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280;">Nama Member</th>
                    <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280;">No HP</th>
                    <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280;">Paket</th>
                    <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280;">Masa Aktif</th>
                    <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280;">Status</th>
                    <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280;">Aksi</th>
                  
            </thead>
            <tbody id="memberTable">
                @foreach($semuaMember as $index => $member)
                <tr style="border-bottom: 1px solid #e5e7eb;" data-member-id="{{ $member['id'] }}">
                    <td style="padding: 12px; font-size: 14px; color: #4b5563;">{{ $index + 1 }}</td>
                    <td style="padding: 12px; font-weight: 500; color: #1f2937;">{{ $member['nama_member'] }}</td>
                    <td style="padding: 12px; font-size: 14px; color: #4b5563;">{{ $member['no_hp'] }}</td>
                    <td style="padding: 12px; font-size: 14px; color: #4b5563;">{{ $member['paket'] }}</td>
                    <td style="padding: 12px; font-size: 14px; color: #4b5563;">{{ $member['expired'] }}</td>
                    <td style="padding: 12px;">
                        @if($member['status'] == 'Aktif')
                            <span style="background-color: #d1fae5; color: #065f46; padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: 500;">
                                🟢 Aktif
                            </span>
                        @else
                            <span style="background-color: #fee2e2; color: #991b1b; padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: 500;">
                                🔴 Expired
                            </span>
                        @endif
                    </td>
                    <td style="padding: 12px;">
                        @if($member['status'] == 'Aktif')
                            <button onclick="checkinMember({{ $member['id'] }})" 
                                    style="background: #22c55e; color: white; border: none; border-radius: 8px; padding: 6px 12px; font-size: 12px; cursor: pointer;">
                                ✅Check-in
                            </button>
                        @else
                            <button onclick="openPerpanjangModal({{ $member['id'] }}, '{{ $member['nama_member'] }}', '{{ $member['no_hp'] }}')" 
                                    style="background: #f59e0b; color: white; border: none; border-radius: 8px; padding: 6px 12px; font-size: 12px; cursor: pointer;">
                                🔄Renew
                            </button>
                        @endif
                    </td>
                 </tr>
                @endforeach
            </tbody>
         </table>
    </div>
    
    <p style="margin-top: 16px; font-size: 12px; color: #6b7280;">
        Total Member: {{ count($semuaMember) }} | Aktif: {{ $totalAktif }} | Expired: {{ $totalExpired }}
    </p>
</div>

<!-- Aturan Check-in -->
<div style="margin-top: 20px; background: #fef9c3; border-radius: 12px; padding: 12px;">
    <p style="font-size: 12px; color: #854d0e; margin: 0;">
        📋 <strong>Aturan Check-in:</strong><br>
        • Paket Harian: 1x sehari<br>
        • Paket Bulanan/Tahunan: maksimal 2x sehari<br>
        • Kapasitas gym: 50 orang
    </p>
</div>

<!-- MODAL PERPANJANG MEMBERSHIP -->
<div id="modalPerpanjang" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(3px);">
    <div style="background: linear-gradient(135deg, #806bf7de, rgba(8, 30, 228, 0.788)); border-radius: 20px; width: 90%; max-width: 450px; padding: 24px; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="font-size: 20px; font-weight: 700; color: white; margin: 0;"> 🔄Renew Membership </h3>
            <button onclick="closePerpanjangModal()" style="background: none; border: none; font-size: 28px; cursor: pointer; color: white;">&times;</button>
        </div>
        
        <form id="perpanjangForm" method="POST" action="">
            @csrf

            <input type="hidden" name="member_id" id="perpanjang_member_id">
            
            <div style="margin-bottom: 16px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Nama Member</label>
                <input type="text" id="perpanjang_nama_member" readonly
                       style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px; background: #f1f5f9; color: #1f2937;">
            </div>
            
            <div style="margin-bottom: 16px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">No HP</label>
                <input type="text" id="perpanjang_no_hp" readonly
                       style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px; background: #f1f5f9; color: #1f2937;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Pilih Paket</label>
                <select name="paket_id" id="perpanjang_paket_id" required
                        style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px; background: white;">
                    <option value=""> Pilih Paket </option>
                    @foreach($pakets as $paket)
                        <option value="{{ $paket->id }}" data-harga="{{ $paket->harga }}">
                            {{ $paket->nama_paket }} - Rp {{ number_format($paket->harga, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div style="margin-bottom: 24px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Total Bayar</label>
                <input type="text" id="perpanjang_total" readonly
                       style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px; background: #f1f5f9; color: #2563eb; font-weight: 700;">
            </div>
            
            <div style="display: flex; gap: 12px;">
                <button type="submit" 
                        style="flex: 2; background: linear-gradient(135deg, #22c55e, #16a34a); color: white; border: none; border-radius: 12px; padding: 12px; font-weight: 600; cursor: pointer;">
                    Proses Perpanjang
                </button>
                <button type="button" onclick="closePerpanjangModal()"
                        style="flex: 1; background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.5); border-radius: 12px; padding: 12px; font-weight: 600; cursor: pointer;">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const searchInput = document.getElementById('searchMember');
    const tableRows = document.querySelectorAll('#memberTable tr');
    let currentMemberId = null;
    
    searchInput.addEventListener('keyup', function() {
        const searchText = this.value.toLowerCase();
        
        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(searchText) || searchText === '') {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
    
   function checkinMember(memberId) {
    console.log('Check-in member ID:', memberId);
    
    fetch('{{ route("kasir.checkin.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ member_id: memberId })
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (data.success) {
            alert('✅ ' + data.message);
            setTimeout(() => location.reload(), 1500);
        } else {
            alert('❌ ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('❌ Error: ' + error.message);
    });
}

function openPerpanjangModal(id, nama, no_hp) {
    document.getElementById('modalPerpanjang').style.display = 'flex';
    document.getElementById('perpanjang_member_id').value = id;
    document.getElementById('perpanjang_nama_member').value = nama;
    document.getElementById('perpanjang_no_hp').value = no_hp;
    document.getElementById('perpanjang_paket_id').value = '';
    document.getElementById('perpanjang_total').value = '';
    document.getElementById('perpanjangForm').action = "{{ route('kasir.membership.renew') }}";
}

function closePerpanjangModal() {
    document.getElementById('modalPerpanjang').style.display = 'none';
}
    
    function closePerpanjangModal() {
        document.getElementById('modalPerpanjang').style.display = 'none';
    }
    
    // Update total harga saat paket dipilih
    document.getElementById('perpanjang_paket_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const harga = selectedOption.getAttribute('data-harga');
        if (harga) {
            const formatted = new Intl.NumberFormat('id-ID').format(harga);
            document.getElementById('perpanjang_total').value = 'Rp ' + formatted;
        } else {
            document.getElementById('perpanjang_total').value = '';
        }
    });
</script>
@endsection