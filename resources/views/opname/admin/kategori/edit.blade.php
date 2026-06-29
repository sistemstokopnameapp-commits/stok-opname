@extends('layouts.app')

@section('content')

<div class="container-fluid">

```
<div class="row justify-content-center">

    <div class="col-lg-6">

        <div class="card shadow border-0">

            <div class="card-header bg-warning">

                <h4 class="mb-0">

                    Edit Kategori

                </h4>

            </div>

            <div class="card-body">

                <form action="{{ route('admin.kategori.update',$category->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">

                        <label class="form-label">
                            Nama Kategori
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ $category->name }}"
                               class="form-control">

                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('admin.kategori') }}"
                           class="btn btn-secondary">

                            Kembali

                        </a>

                        <button class="btn btn-success">

                            Update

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
