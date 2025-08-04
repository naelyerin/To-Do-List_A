
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Task Baru</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Oops!</strong> Ada kesalahan input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Judul</label>
            <input type="text" name="title" class="form-control" placeholder="Judul task" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi singkat"></textarea>
        </div>

        <div class="mb-3">
            <label for="date" class="form-label">Tanggal</label>
            <input type="date" name="date" class="form-control">
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status Prioritas</label>
            <select name="status" class="form-control" required>
                <option value="penting">Penting</option>
                <option value="kurang penting">Kurang Penting</option>
                <option value="tidak penting" selected>Tidak Penting</option>
            </select>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="is_completed" class="form-check-input" id="is_completed">
            <label class="form-check-label" for="is_completed">Tandai sebagai selesai</label>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Task</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
