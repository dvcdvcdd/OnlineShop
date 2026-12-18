<x-layout title="Register">
<form action="/register" method="POST" >
    @csrf
    <div class="mb-3">
        <label class="form-label">Nama</label>
            <input class="form-control"
             type="text" name="name">
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
            <input class="form-control"
             type="email" name="email">
    </div>
    <div class="mb-3">
        <label class="form-label">Password</label>
            <input class="form-control"
             type="password" name="password">
    </div>
    <div class="mb-3">
        <label class="form-label">Konfirmasi Password</label>
        <input class="form-control"
        type="password" name="password_confirmation">
    </div>
      <button type="submit" class="btn btn-primary">Daftar</button>
</form>
</x-layout>
