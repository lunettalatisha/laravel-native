@extends('templates.layout')

@section('content')
<div class="card p-4 my-4 mx-auto w-75">
    <form>
        <div class="mb-3">
            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama_lengkap" class="form-control"
            onkeyup="detectlegth(event)">
            <span class="text-danger" id="text-warning-wrapper"></span>
        </div>

        <div class="mb-3">
            <label for="tingkat" class="form-label">Tingkat</label>
            <select id="tingkat" class="form-select">
                <option disabled hidden selected>Pilih</option>
                <option value="X">X</option>
                <option value="XI">XI</option>
                <option value="XII">XII</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="jurusan" class="form-label">Jurusan</label>
            <select id="jurusan" class="form-select">
                <option disabled hidden selected>Pilih</option>
                <option value="PPLG">PPLG</option>
                <option value="TKJ">TKJ</option>
                <option value="RPL">DKV</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="rayon" class="form-label">Rayon</label>
            <select id="rayon" class="form-select">
                <option disabled hidden selected>Pilih</option>
                <option value="Cis">Cis</option>
                <option value="Cib">Cib</option>
                <option value="Wik">Wik</option>
            </select>
        </div>

        <div class="d-grid gap-2">
            <button class="btn btn-primary">Kirim</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function detectlegth(event) {
    if (event.target.value.length < 3) {
    document.querySelector("#text-warning-wrapper").innerText = "Nama Lengkap tidak boleh kurang dari 3!";
}
    else{
    document.querySelector("#text-warning-wrapper").innerText = "";
}
}
</script>
@endpush
