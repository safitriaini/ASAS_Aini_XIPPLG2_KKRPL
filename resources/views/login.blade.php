@extends('layouts.app')

@section('content')
<div style="display: flex; justify-content: center; align-items: center; min-height: 75vh; padding: 20px;">
    <div style="background: #ffffff; width: 100%; max-width: 450px; border-radius: 24px; padding: 35px; box-shadow: 0 10px 30px rgba(139, 30, 139, 0.08); border: 1px solid #f3d9f3; text-align: center;">
        
        <div style="display: flex; background: #fcebfd; padding: 5px; border-radius: 14px; border: 1px solid #efd5ef; margin-bottom: 26px;">
            <button type="button" id="tabPublic" onclick="switchRole('public')" style="flex: 1; padding: 10px; border: none; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; background: #8b1e8b; color: #ffffff; transition: all 0.2s;">
                Public / Siswa
            </button>
            <button type="button" id="tabAdmin" onclick="switchRole('admin')" style="flex: 1; padding: 10px; border: none; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; background: transparent; color: #8b1e8b; transition: all 0.2s;">
                Administrator
            </button>
        </div>

        <div style="display: inline-flex; align-items: center; justify-content: center; width: 64px; height: 64px; background: #fcebfd; border: 1px solid #e2bde2; border-radius: 18px; margin-bottom: 18px;">
            <!-- Icon Public -->
            <svg id="iconPublic" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#8b1e8b" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
            </svg>
            <svg id="iconAdmin" style="display: none;" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#8b1e8b" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                <polyline points="9 12 11 14 15 10"></polyline>
            </svg>
        </div>

        <div id="roleLabel" style="font-size: 11px; font-weight: 700; letter-spacing: 1px; color: #a12da1; text-transform: uppercase; margin-bottom: 6px;">
            PORTAL JURUSAN PPLG
        </div>
        <h2 id="roleTitle" style="margin: 0 0 6px 0; color: #8b1e8b; font-size: 24px; font-weight: 700;">
            Login Public / Siswa
        </h2>
        <p id="roleDesc" style="color: #666; font-size: 13px; margin: 0 0 26px 0;">
            Masuk menggunakan NIS atau akun tamu untuk melihat informasi akademik
        </p>

      <form action="{{ route('login.proses') }}" method="POST" style="text-align: left;">
    @csrf
    <input type="hidden" name="role" id="roleInput" value="public">
            
            <div style="margin-bottom: 16px;">
                <label id="usernameLabel" style="display: block; font-size: 13px; font-weight: 600; color: #4a204a; margin-bottom: 6px;">NIS / Username</label>
                <input type="text" id="usernameInput" name="username" placeholder="Contoh: 222310123" required style="width: 100%; padding: 12px 16px; border: 1px solid #efd5ef; border-radius: 12px; font-size: 14px; background: #fffdfd; outline: none; transition: border 0.2s; box-sizing: border-box;" onfocus="this.style.borderColor='#8b1e8b'" onblur="this.style.borderColor='#efd5ef'">
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #4a204a; margin-bottom: 6px;">Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required style="width: 100%; padding: 12px 16px; border: 1px solid #efd5ef; border-radius: 12px; font-size: 14px; background: #fffdfd; outline: none; transition: border 0.2s; box-sizing: border-box;" onfocus="this.style.borderColor='#8b1e8b'" onblur="this.style.borderColor='#efd5ef'">
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; font-size: 13px;">
                <label style="display: flex; align-items: center; gap: 6px; color: #555; cursor: pointer;">
                    <input type="checkbox" name="remember" style="accent-color: #8b1e8b; width: 16px; height: 16px;"> Ingat saya
                </label>
                <a href="#" style="color: #8b1e8b; text-decoration: none; font-weight: 500;">Lupa Password?</a>
            </div>

            <button type="submit" id="submitBtn" style="width: 100%; background: #8b1e8b; color: #ffffff; border: none; padding: 14px; border-radius: 12px; font-size: 15px; font-weight: 600; cursor: pointer; transition: background 0.2s; box-shadow: 0 4px 12px rgba(139, 30, 139, 0.2);" onmouseover="this.style.background='#751775'" onmouseout="this.style.background='#8b1e8b'">
                MASUK SEBAGAI SISWA
            </button>
        </form>

        <div style="margin-top: 22px; font-size: 13px; color: #777;">
            <a href="{{ url('/') }}" style="color: #8b1e8b; text-decoration: none; font-weight: 600;">← Kembali ke Beranda Utama</a>
        </div>

    </div>
</div>

<script>
    function switchRole(role) {
        const tabPublic = document.getElementById('tabPublic');
        const tabAdmin = document.getElementById('tabAdmin');
        const iconPublic = document.getElementById('iconPublic');
        const iconAdmin = document.getElementById('iconAdmin');
        const roleLabel = document.getElementById('roleLabel');
        const roleTitle = document.getElementById('roleTitle');
        const roleDesc = document.getElementById('roleDesc');
        const usernameLabel = document.getElementById('usernameLabel');
        const usernameInput = document.getElementById('usernameInput');
        const submitBtn = document.getElementById('submitBtn');
        const roleInput = document.getElementById('roleInput');

        roleInput.value = role;

        if (role === 'public') {
            tabPublic.style.background = '#8b1e8b';
            tabPublic.style.color = '#ffffff';
            tabAdmin.style.background = 'transparent';
            tabAdmin.style.color = '#8b1e8b';

            iconPublic.style.display = 'block';
            iconAdmin.style.display = 'none';

            roleLabel.innerText = 'PORTAL JURUSAN PPLG';
            roleTitle.innerText = 'Login Public / Siswa';
            roleDesc.innerText = 'Masuk menggunakan NIS atau akun tamu untuk melihat informasi akademik';
            usernameLabel.innerText = 'NIS / Username';
            usernameInput.placeholder = 'Contoh: 222310123';
            submitBtn.innerText = 'MASUK SEBAGAI SISWA';
        } else {
            tabAdmin.style.background = '#8b1e8b';
            tabAdmin.style.color = '#ffffff';
            tabPublic.style.background = 'transparent';
            tabPublic.style.color = '#8b1e8b';

            iconPublic.style.display = 'none';
            iconAdmin.style.display = 'block';

            roleLabel.innerText = 'PANEL KENDALI';
            roleTitle.innerText = 'Administrator Login';
            roleDesc.innerText = 'Masukkan kredensial akun untuk mengelola data guru dan fasilitas PPLG';
            usernameLabel.innerText = 'Username / Email Admin';
            usernameInput.placeholder = 'Masukkan username admin';
            submitBtn.innerText = 'MASUK KE PANEL ADMIN';
        }
    }
</script>
@endsection