let currentUser = null;

function showLogin() {
    const nama = prompt("Masukkan nama Anda:");
    
    if (nama && nama.trim() !== "") {
        currentUser = {
            nama: nama.trim(),
            avatar: nama.trim().charAt(0).toUpperCase() 
        };
        
        updateUserMenu();
        alert(`Selamat datang, ${currentUser.nama}!`);
    }
}

function updateUserMenu() {
    const userMenu = document.getElementById('userMenu');
    
    if (currentUser) {
        userMenu.innerHTML = `
            <div class="user-info">
                <div class="user-avatar">${currentUser.avatar}</div>
                <span class="user-name">Halo, ${currentUser.nama}</span>
            </div>
            <ul class="user-dropdown">
                <li><a href="#profile">👤 Profile</a></li>
                <li><a href="#" onclick="logout()">🚪 Logout</a></li>
            </ul>
        `;
    } else {
        userMenu.innerHTML = `
            <a href="#" class="btn-login" onclick="showLogin()">Login</a>
        `;
    }
}

function logout() {
    if (confirm('Yakin ingin logout?')) {
        currentUser = null;
        updateUserMenu();
        alert('Logout berhasil!');
    }
}

window.onload = function() {
    
};

