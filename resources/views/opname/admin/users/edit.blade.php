@extends('layouts.app')

@section('content')

<div class="container-fluid">

```
<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card shadow border-0">

            <div class="card-header bg-warning">

                <h4 class="mb-0">

                    <i class="fas fa-user-edit me-2"></i>

                    Edit User

                </h4>

            </div>

            <div class="card-body">

                <form action="{{ route('admin.users.update',$user->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label class="form-label">
                            Nama Lengkap
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ $user->name }}"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               value="{{ $user->email }}"
                               class="form-control">

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Role
                        </label>

                        <select name="role"
                                class="form-select">

                            <option value="admin"
                                {{ $user->role == 'admin' ? 'selected' : '' }}>
                                Admin
                            </option>

                            <option value="manager"
                                {{ $user->role == 'manager' ? 'selected' : '' }}>
                                Manager
                            </option>

                            <option value="crew"
                                {{ $user->role == 'crew' ? 'selected' : '' }}>
                                Crew
                            </option>

                        </select>

                    </div>
                    <div class="mb-4">

    <label class="form-label">
        Cabang
    </label>

    <select name="cabang_id" class="form-select">

        @foreach($cabangs as $cabang)

        <option
            value="{{ $cabang->id }}"
            {{ $user->cabang_id == $cabang->id ? 'selected' : '' }}>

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

                            Update Data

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
