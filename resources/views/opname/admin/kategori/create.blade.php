@extends('layouts.app')

@section('content')

<div class="container-fluid">

```
<div class="row justify-content-center">

    <div class="col-lg-6">

        <div class="card shadow border-0">

            <div class="card-header bg-primary text-white">

                <h4 class="mb-0">

                    Tambah Kategori

                </h4>

            </div>

            <div class="card-body">

                <form action="{{ route('admin.kategori.store') }}"
                      method="POST">

                    @csrf

                    <div class="mb-4">

                        <label class="form-label">
                            Nama Kategori
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               required>

                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('admin.kategori') }}"
                           class="btn btn-secondary">

                            Kembali

                        </a>

                        <button class="btn btn-success">

                            Simpan

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>
```

</div>

@endsection
