@extends('layout')

@section('content')
    @if (session('successUpdate'))
         <div class="alert alert-seccess">
             {{session('successUpdate')}}
         </div>
    @endif
    @if (session('successDelete'))
        <div class="alert alert-warning">
             {{session('successDelete')}}
        </div>
    @endif
    @if (session('done'))
        <div class="alert alert-success">
             {{session('done')}}
        </div>
    @endif
    @if (session::get('addTodo'))
         <div class="alert alert-success">
             {{ Session::get('addTodo') }}
         </div>
     @endif
    <div class="container mt-5">
        <table class="table table-success table-striped table-bordered">
            <tr>
                <td>No</td>
                <td>Kegiatan</td>
                <td>Deskripsi</td>
                <td>Batas Waktu</td>
                <td>Status</td>
                <td>Aksi</td>
            <tr></tr>
        </table>
    </div>
@endsection
    <td>{{ $todo['status'] == 1 ? 'Complated' : 'On-Process' }}</td>
    <td class="d-flex">
    {{-- karena path {id} merupakan path dinamis, jadi kita harus isi path dinamis tersebut. karena kita mengisinya dengan data dinamis/data dari database jd buat isi nya pake kurung kurawal dua kali --}}
    <div class="me-2">
        <a href="{{route('todo.edit', $todo['id'])}}" class="btn btn-primary">Edit</a>
    </div>
    {{-- fitur delete harus menggunakan form lagi. tombol hapusnya disimpan di tag button type submit. kenapa pake form? karena kita kan mau ubah (hapus itu masuk ke ubah data kan?), nah kalo mau ubah data di database itu harus pake form --}}
    <form action="{{route('todo.destroy', $todo['id'])}}" method="POST" class="me-2">
        @csrf
        {{-- menimpa method="POST", karena di route nya menggunakan method delete --}}
        @method('DELETE')
        <button type="submit" class="btn btn-warning">Hapus</button>
    </form>
    <td>
        <a href="{{route('todo.edit', $todo['id'])}}">Edit</a> | <a href="">Hapus</a>
        <div class="me-2">
    <a href="{{ route('todo.edit', $todo['id']) }}" class="btn btn-primary">Edit</a>
</div>
{{-- fitur delete harus menggunakan form lagi. tombol hapusnya disimpan di tag button type submit. kenapa pake form? karena kita kan mau ubah (hapus itu masuk ke ubah data kan?), nah kalo mau ubah2 data di database itu harus pake form --}}
<form action="{{ route('todo.destroy', $todo['id']) }}" method="POST" class="me-2">
    @csrf
    {{-- menimpa method="POST", karena di route nya menggunakan method delete --}}
    @method('DELETE')
    <button type="submit" class="btn btn-warning">Hapus</button>
</form>

{{-- button hanya ditampilkan untuk todo yang statusnya masih 0 (on-process) --}}
@if ($todo['status'] == 0)
<form action="/complated/{{ $todo['id'] }}" method="POST">
    @csrf
    @method('PATCH')
    <button class="btn btn-success">Complated</button>
</form>
@endif
