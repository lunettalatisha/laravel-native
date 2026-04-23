@extends('templates.layout')

@section('content')
<div class="d-flex justify-content-end my-3">
    <a href="{{route('students.create')}}" class="btn btn-success">Tambah Data</a>
</div>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Nis</th>
            <th>Nama</th>
            <th>Rombel</th>
            <th>Rayon</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>12410278</td>
            <td>Tutut</td>
            <td>PPLG X 2</td>
            <td>Cisarua 5</td>
            <td class="d-flex
            justify content -center">
            <button class ="btn btn-primary me-3">Edit</button>
            <button class ="btn btn-danger">Delete</button>
            </td>
        </tr>
        <tr>
            <td>2</td>
            <td>12410980</td>
            <td>Lunetta</td>
            <td>PPLG X 2</td>
            <td>Wikrama 1   </td>
            <td class="d-flex
            justify content -center">
            <button class ="btn btn-primary me-3">Edit</button>
            <button class ="btn btn-danger">Delete</button>
            </td>
        </tr>
    </tbody>
</table>
@endsection
