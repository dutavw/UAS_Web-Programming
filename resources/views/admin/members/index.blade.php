<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Member - Rasa Nusantara</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f6f7f4;
            margin: 0;
        }

        /* HEADER */
        header {
            background: #2e6b3f;
            color: #fff;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            /* font-family: "Playfair Display", serif; */
        }

        header h1 {
            font-family: "Playfair Display", serif;
        }

        header h2 {
            margin-top: 20px;
            font-family: "Playfair Display", serif;
        }

        /* CONTAINER */
        .container {
            padding: 30px;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0,0,0,.08);
        }

        h2 {
            margin-top: 0;
        }

        /* BUTTON */
        .btn {
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 14px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-add {
            background: #2e6b3f;
            color: #fff;
            margin-bottom: 15px;
            display: inline-block;
        }

        .btn-edit {
            background: #f4b400;
            color: #fff;
        }

        .btn-delete {
            background: #d93025;
            color: #fff;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-top: 15px;
        }

        /* Header */
        th {
            background: #2e6b3f;
            color: #fff;
            font-weight: 600;
            padding: 14px 12px;
            border-right: 1px solid rgba(255,255,255,.3);
        }

        /* Hilangkan garis kanan terakhir */
        th:last-child {
            border-right: none;
        }

        /* Isi tabel */
        td {
            padding: 14px 12px;
            text-align: center;
            vertical-align: middle;
            color: #333;
            border-bottom: 1px solid #e5e5e5;   /* GARIS HORIZONTAL */
            border-right: 1px solid #e5e5e5;    /* GARIS VERTIKAL */
        }

        /* Hilangkan garis kanan terakhir */
        td:last-child {
            border-right: none;
        }

        /* Nama & Email rata kiri */
        td:nth-child(2),
        td:nth-child(4) {
            text-align: left;
        }

        /* Aksi */
        .aksi {
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        .success {
            color: #2e6b3f;
            margin-top: 10px;
            font-weight: 600;
        }

        /* POPUP Add-Edit */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
            align-items: center;
            justify-content: center;
        }

        .modal-box {
            background: #fff;
            width: 420px;
            border-radius: 12px;
            padding: 25px;
            animation: fadeIn .3s ease;
        }

        .modal-box h2 {
            margin-bottom: 20px;
            color: #2e6b3f;
            text-align: center;
        }

        .modal-box label {
            display: block;
            margin-top: 12px;
            font-weight: 600;
        }

        .modal-box input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .modal-action {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        /* Samakan ukuran kolom input & textarea */
        .modal-box input,
        .modal-box textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        /* Opsional: agar textarea tidak lebih kecil */
        .modal-box textarea {
            resize: vertical;
        }

        .btn-save {
            background: #2e6b3f;
            color: #fff;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-cancel {
            background: #ddd;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        @keyframes fadeIn {
            from { transform: scale(.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body>

<header>
    <h2>Admin Member</h2>
    <h1>Rasa Nusantara</h1>
    <a href="/">← Kembali ke Website</a>
</header>

<div class="container">
    <div class="card">

        <h2>Data Member</h2>

        <button class="btn-save" onclick="openAddModal()">+ Tambah Member</button>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <table>
            <thead>
                <tr>
                    <th style="width:5%;">No</th>
                    <th style="width:20%;">Nama</th>
                    <th style="width:5%;">Umur</th>
                    <th style="width:30%;">Alamat</th>
                    <th style="width:10%;">Telepon</th>
                    <th style="width:25%;">Email</th>
                    <th style="width:15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($members as $m)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $m->nama }}</td>
                    <td>{{ $m->umur }}</td>
                    <td>{{ $m->alamat }}</td>
                    <td>{{ $m->telepon }}</td>
                    <td>{{ $m->email }}</td>
                    <td>
                        <div class="aksi">
                            <button type="button" class="btn-edit"
                            onclick='openEditModal(@json($m))'>
                                Edit
                            </button>
                            <form action="/admin/members/{{ $m->id }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-delete"
                                    onclick="return confirm('Yakin ingin menghapus member ini?')">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- MODAL TAMBAH MEMBER -->
        <div class="modal" id="addModal">
            <div class="modal-box">
                <h2>Tambah Member</h2>

                <form method="POST" action="{{ url('/admin/members') }}">
                    @csrf

                    <label>Nama</label>
                    <input type="text" name="nama" required>

                    <label>Umur</label>
                    <input type="number" name="umur" required>

                    <label>Alamat</label>
                    <textarea name="alamat" rows="3" required></textarea>

                    <label>Telepon</label>
                    <input type="text" name="telepon" required>

                    <label>Email</label>
                    <input type="email" name="email" required>

                    <div class="modal-action">
                        <button type="button" class="btn-cancel" onclick="closeAddModal()">Batal</button>
                        <button type="submit" class="btn-save">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL EDIT MEMBER -->
        <div class="modal" id="editModal">
            <div class="modal-box">
                <h2>Edit Member</h2>

                <form method="POST" action="{{ route('admin.members.update') }}">
                    @csrf
                    <input type="hidden" name="id" id="editId">

                    <label>Nama</label>
                    <input type="text" name="nama" id="editNama" required>

                    <label>Umur</label>
                    <input type="number" name="umur" id="editUmur" required>

                    <label>Alamat</label>
                    <textarea name="alamat" id="editAlamat" rows="3" required></textarea>

                    <label>Email</label>
                    <input type="email" name="email" id="editEmail" required>

                    <label>Telepon</label>
                    <input type="text" name="telepon" id="editTelepon" required>

                    <div class="modal-action">
                        <button type="button" class="btn-cancel" onclick="closeEditModal()">Batal</button>
                        <button type="submit" class="btn-save">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
    function openAddModal() {
        document.getElementById('addModal').style.display = 'flex';
    }

    function closeAddModal() {
        document.getElementById('addModal').style.display = 'none';
    }

    function openEditModal(member) {
        document.getElementById('editModal').style.display = 'flex';

        document.getElementById('editId').value = member.id;
        document.getElementById('editNama').value = member.nama;
        document.getElementById('editUmur').value = member.umur;
        document.getElementById('editAlamat').value = member.alamat;
        document.getElementById('editTelepon').value = member.telepon;
        document.getElementById('editEmail').value = member.email;
    }

    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }
</script>

</body>
</html>
