@extends('layouts.app')
@section('content')

<div class="container-fluid">

```
<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card shadow border-0">

            <div class="card-header bg-primary text-white">

                <h4 class="mb-0">

                    <i class="fas fa-user-plus me-2"></i>

                    Tambah User Baru

                </h4>

            </div>

            <div class="card-body">

                <form action="{{ route('admin.users.store') }}"
                      method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">
                            Nama Lengkap
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Password
                        </label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Role
                        </label>

                        <select name="role"
                                class="form-select">

                            <option value="admin">
                                Admin
                            </option>

                            <option value="manager">
                                Manager
                            </option>

                            <option value="crew">
                                Crew
                            </option>

                        </select>

                    </div>
                    <div class="mb-4">

    <label class="form-label">
        Cabang
    </label>

    <select name="cabang_id" class="form-select">

        <option value="">
            Pilih Cabang
        </option>

        @foreach($cabangs as $cabang)

        <option value="{{ $cabang->id }}">
            {{ $cabang->nama }}
        </option>

        @endforeach

    </select>

</div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('admin.users') }}"
                           class="btn btn-secondary">

                            Kembali

                        </a>

                        <button class="btn btn-success">

                            <i class="fas fa-save me-2"></i>

                            Simpan

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

</div>

@endsection
