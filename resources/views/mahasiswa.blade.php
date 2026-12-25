@extends('layouts.backend')

@section('content')

<div class="container mt-4">

    <h3>Data Mahasiswa</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('mahasiswa.create') }}" class="btn btn-success mb-3">
        Tambah Data Mahasiswa
    </a>

    <form action="{{ route('mahasiswa.index') }}" method="GET" class="mb-3">
        <div class="input-group mt-4">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Cari NIM/Nama/.......">
            <button type="submit" class="btn btn-primary">Cari</button>
            @if (request('search'))
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary ms-2">Reset</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama</th>
                    <th scope="col">NIM</th>
                    <th scope="col">Prodi</th>
                    <th scope="col">Email</th>
                    <th scope="col">No HP</th>
                    <th scope="col">Foto</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($data as $m)
                    <tr>
                        <th scope="row">{{ $data->firstItem() + $loop->index }}</th>
                        <td>{{ $m->nama }}</td>
                        <td>{{ $m->nim }}</td>
                        <td class="text-nowrap">{{ $m->prodi }}</td>
                        <td>{{ $m->email }}</td>
                        <td>{{ $m->nohp }}</td>

                        <td>
                            @if ($m->foto)
                                <img src="{{ asset('images/' . $m->foto) }}"
                                     width="60" alt="Foto {{ $m->nama }}">
                            @else
                                Belum ada foto
                            @endif
                        </td>

                        <td class="text-nowrap">
                            <a href="/tampildata/{{ $m->id }}" class="btn btn-primary btn-sm">Edit</a>

                            <form action="{{ route('mahasiswa.hapus', $m->id) }}" method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">
                            Data mahasiswa belum tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

        {{ $data->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection