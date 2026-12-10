@extends(session('role') == 'admin' ? 'layouts.admin' : 'layouts.toko')

@section('isi')
<h3>Profil Saya</h3>
<hr>

<form action="/profil" method="POST" style="max-width: 500px;">
    @csrf
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" value="{{ $user->name }}">
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ $user->email }}">
    </div>

    <p class="text-muted">Isi bagian di bawah ini hanya jika ingin mengganti password</p>
    <div class="mb-3">
        <label>Password Lama</label>
        <input type="password" name="password_lama" class="form-control">
    </div>
    <div class="mb-3">
        <label>Password Baru</label>
        <input type="password" name="password_baru" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
@endsection
