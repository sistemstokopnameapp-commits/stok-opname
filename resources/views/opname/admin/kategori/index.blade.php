@extends('layouts.app')

@section('content')

<div class="container-fluid">

```
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Kategori Barang</h2>
        <p class="text-muted mb-0">
            Kelola kategori produk inventaris
        </p>
    </div>

    <a href="{{ route('admin.kategori.create') }}"
       class="btn btn-primary">

        <i class="fas fa-plus me-2"></i>
        Tambah Kategori

    </a>

</div>

<div class="card shadow border-0">

    <div class="card-body">

        <table class="table table-hover">

            <thead class="table-light">

                <tr>

                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Total Produk</th>
                    <th width="180">Aksi</th>

                </tr>

            </thead>

            <tbody>

            @forelse($categories as $category)

                <tr>

                    <td>{{ $category->id }}</td>

                    <td>
                        {{ $category->name }}
                    </td>

                    <td>
                        {{ $category->products->count() }}
                    </td>

                    <td>

                        <a href="{{ route('admin.kategori.edit',$category->id) }}"
                           class="btn btn-warning btn-sm">

                            <i class="fas fa-edit"></i>

                        </a>

                        <form action="{{ route('admin.kategori.delete',$category->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('Hapus kategori?')"
                                class="btn btn-danger btn-sm">

                                <i class="fas fa-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="4"
                        class="text-center">

                        Belum ada kategori

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>
```

</div>

@endsection
