@extends('layouts.app')

@section('content')
<a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">
    + Tambah Kategori
</a>

<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>
    @foreach($categories as $key => $category)
    <tr>
        <td>{{ $key + 1 }}</td>
        <td>{{ $category->name }}</td>
        <td>
            <a href="{{ route('categories.edit', $category->id) }}"
               class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('categories.destroy', $category->id) }}"
                  method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus data?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
