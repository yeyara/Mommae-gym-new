@extends('layouts.kasir')

@section('title', 'Membership Paket')

@section('content')
<!-- Header dengan Keranjang -->
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Paket Membership</h1>
    </div>
    <div class="flex items-center gap-4">
        <div class="bg-white px-6 py-3 rounded-lg shadow-sm">
            <p class="text-gray-600 font-medium">{{ now()->format('l, d F Y') }}</p>
        </div>
        <button onclick="showCart()" 
                style="background: linear-gradient(135deg, #22c55e, #16a34a); color: white; border: none; border-radius: 16px; padding: 12px 24px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: 600; box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3); transition: all 0.3s; position: relative;"
                onmouseover="this.style.transform='scale(1.02)'"
                onmouseout="this.style.transform='scale(1)'">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span>Keranjang</span>
            @if($totalCart > 0)
                <span style="position: absolute; top: -8px; right: -8px; background-color: #ef4444; color: white; font-size: 12px; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    {{ $totalCart }}
                </span>
            @endif
        </button>
    </div>
</div>

<!-- Toast Notifikasi Sederhana -->
<div id="toast" style="position: fixed; bottom: 30px; right: 30px; background: #22c55e; color: white; padding: 12px 20px; border-radius: 10px; z-index: 9999; display: none; font-weight: 500;">
    <span id="toastMessage"></span>
</div>

<!-- Grid Card Paket -->
<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px;">
    @foreach($pakets as $paket)
    <!-- Card Paket -->
    <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
            <div>
                <p style="color: #64748b; font-size: 14px; font-weight: 500; letter-spacing: 0.5px; margin: 0 0 8px 0;">{{ $paket->nama_paket }}</p>
                <h3 style="color: #0f172a; font-size: 32px; font-weight: 700; margin: 0; line-height: 1.2;">Rp {{ number_format($paket->harga, 0, ',', '.') }}</h3>
                <p style="color: #64748b; font-size: 14px; margin-top: 8px;">Durasi: {{ $paket->durasi_hari }} hari</p>
            </div>
            <div style="background: linear-gradient(135deg, #3b82f6, #2563eb); border-radius: 18px; padding: 16px; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8">
                    <path d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
        
        <!-- Info Member Aktif -->
        <div style="margin-bottom: 20px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="background-color: #22c55e; width: 8px; height: 8px; border-radius: 50%; display: inline-block;"></span>
                <span style="color: #4b5563; font-size: 14px;">{{ $paket->jumlah_aktif }} Member Aktif</span>
            </div>
        </div>

        <!-- Tombol Keranjang -->
        <button onclick="addToCart({{ $paket->id }})" 
                style="width: 100%; background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; border: none; border-radius: 12px; padding: 12px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: center; gap: 8px;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            Tambah ke Keranjang
        </button>
    </div>
    @endforeach
</div>

<script>
    function showToast(message) {
        const toast = document.getElementById('toast');
        const toastMessage = document.getElementById('toastMessage');
        toastMessage.textContent = message;
        toast.style.display = 'block';
        setTimeout(() => {
            toast.style.display = 'none';
        }, 1500);
    }
    
    function addToCart(paketId) {
        fetch('{{ route("kasir.membership.cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ paket_id: paketId })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                updateCartIcon(data.total);
                showToast('✓ Paket ditambahkan');
            } else {
                showToast('✗ Gagal menambahkan');
            }
        })
        .catch(error => {
            showToast('✗ Terjadi kesalahan');
        });
    }

    function showCart() {
        window.location.href = '{{ route("kasir.membership.checkout") }}?step=member';
    }

    function updateCartIcon(total) {
        const button = document.querySelector('button[onclick="showCart()"]');
        if (!button) return;
        
        let badge = button.querySelector('span[style*="background-color: #ef4444"]');
        
        if (total > 0) {
            if (badge) {
                badge.textContent = total;
                badge.style.display = 'flex';
            } else {
                const newBadge = document.createElement('span');
                newBadge.style.cssText = 'position: absolute; top: -8px; right: -8px; background-color: #ef4444; color: white; font-size: 12px; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;';
                newBadge.textContent = total;
                button.style.position = 'relative';
                button.appendChild(newBadge);
            }
        } else {
            if (badge) {
                badge.style.display = 'none';
            }
        }
    }
</script>
@endsection