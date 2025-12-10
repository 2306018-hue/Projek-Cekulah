@extends('layouts.main')
@section('title', 'Tentang Saya')

@section('content')
<div class="container">
    <div class="header-title">{{ $judul }}</div>

    <div class="profile-card" style="text-align: center;">
        
        <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto; border: 2px solid var(--accent-color);">
            <span style="font-size: 2rem; color: white;">🎓</span>
        </div>

        <h2 style="color: white; margin-bottom: 5px;">Bagas SJW</h2>
        <p style="color: var(--accent-color); font-weight: 600; letter-spacing: 1px; margin-bottom: 20px;">
            {{ $kampus }}
        </p>

        <hr style="border: 0; height: 1px; background: rgba(255,255,255,0.2); width: 50%; margin: 0 auto 30px auto;">

        <p style="color: rgba(255,255,255,0.8); line-height: 1.6; max-width: 600px; margin: 0 auto 40px auto;">
            {{ $deskripsi }}
        </p>

        <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
            
            <div style="background: rgba(255,255,255,0.05); padding: 15px 25px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.1);">
                <h3 style="color: white; font-size: 1.5rem;">{{ $statistik['tahun'] }}</h3>
                <small style="color: gray;">Tahun</small>
            </div>

            <div style="background: rgba(255,255,255,0.05); padding: 15px 25px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.1);">
                <h3 style="color: white; font-size: 1.5rem;">Sem {{ $statistik['semester'] }}</h3>
                <small style="color: gray;">Tingkat</small>
            </div>

            <div style="background: rgba(255,255,255,0.05); padding: 15px 25px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.1);">
                <h3 style="color: white; font-size: 1.5rem;">{{ $statistik['tugas'] }}</h3>
                <small style="color: gray;">Matkul</small>
            </div>

        </div>

    </div>
</div>
@endsection