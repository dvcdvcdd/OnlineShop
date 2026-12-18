<x-layout title="Register">
<form action="/register" method="POST" >
    @csrf
    <div class="mb-3">
        <label class="form-label"></label>
            <input class="form-control"
             type="text" name="name">
    </div>
    <div class="mb-3">
        <label class="form-label"></label>
            <input class="form-control"
             type="text" name="email">
    </div>
    <div class="mb-3">
        <label class="form-label"></label>
            <input class="form-control"
             type="text" name="password">
             <button type="Submit" class="btn btn-primary"></button>
    </div>
</form>
</x-layout>
