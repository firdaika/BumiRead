<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Card</title>
    <link href="{{ asset('css/profile.css') }}" rel="stylesheet">
</head>
<body>

    <div class="back-button">
        <a href="{{ route('dasboard')}}">
      <img src="{{ asset('asset/back-button.png') }}" style="cursor:pointer"></a>
    </div>

    <div class="card">
        <div class="profile-header">
            <div class="avatar-container">
                 @if(Auth::user()->foto)

                    <img
                        src="{{ asset('storage/' . Auth::user()->foto) }}"
                        class="avatar-icon">

                @else

                    <img
                        src="{{ asset('asset/user.png') }}"
                        class="avatar-icon">

                @endif
            </div>
        </div>

        <div class="profile-info">
             <h1 class="nama-display">{{ Auth::user()->nama }}</h1>
             <p class="email-display">{{ Auth::user()->email }}</p>
        </div>

        <button class="edit-btn" onclick="openModal()">Edit Profile</button>
    </div>

    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Edit Your Profile</h2>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="input-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ Auth::user()->nama }}" required>
                </div>

                <div class="input-group">
                    <label>Foto Profil</label>
                    <input type="file" name="foto" accept="image/*">
                </div>

                <button type="submit" class="save-btn">Save Changes</button>
            </form>
        </div>
    </div>

    <script>
        // Fungsi untuk menampilkan modal
        function openModal() {
            document.getElementById("editModal").style.display = "flex";
        }

        // Fungsi untuk menutup modal
        function closeModal() {
            document.getElementById("editModal").style.display = "none";
        }

        // Menutup modal jika area di luar kotak putih diklik
        window.onclick = function(event) {
            let modal = document.getElementById("editModal");
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
</body>
</html>
