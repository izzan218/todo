@extends('layout')

@section('content')
    @if (Session('successUpdate'))
        <div class="alert alert-success">
            {{ Session('successUpdate') }}
        </div>
    @endif
    @if (Session('successDelete'))
        <div class="alert alert-warning">
            {{ Session('successDelete') }}
        </div>
    @endif
    @if (Session('done'))
        <div class="alert alert-success">
            {{ Session('done') }}
        </div>
    @endif
    @if (Session::get('notAllowed'))
        <div class="alert alert-danger">
            {{ Session::get('notAllowed') }}
        </div>
    @endif
    @if (Session::get('addTodo'))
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
        </tr>
        @php
            $no = 1;
        @endphp
        @foreach ($todos as $todo)
        <tr>
            {{-- tiap di looping, $no bakal ditambah 1 --}}
            <td>{{ $no++ }}</td>
            <td>{{ $todo['title'] }}</td>
            <td>{{ $todo['description'] }}</td>
            {{-- Carbon : package date pada laravel, nntinya si date yg 2022-11-22 formatnya jadi 22 November, 2022 --}}
            <td>{{ \Carbon\Carbon::parse($todo['date'])->format('j F, Y') }}</td>
            {{-- konsep ternary, if statusnya 1 nampilin teks complated kalo 0 nampilin teks on-process . status tuh boolean kan? cmn antara 1 atau 0 --}}
            <td>{{ $todo['status'] == 1 ? 'Complated' : 'On-Process' }}</td>
            <td>
                <div class="me-2">
                    <a href="{{route('todo.edit', $todo['id'])}}">Edit</a>
                </div>
                <form action="{{ route('todo.destroy', $todo['id']) }}" method="POST" class="me-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-warning">Hapus</button>
                </form>
                @if ($todo['status'] == 0)
                <form action="{{ route('todo.update-complated', $todo['id']) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-success">Complated</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </table>
    </div>
@endsection