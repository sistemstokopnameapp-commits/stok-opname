@extends('layouts.app')

@section('content')

<div class="container-fluid">

```
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">
            User Management
        </h2>

        <p class="text-muted mb-0">
            Kelola seluruh akun pengguna sistem
        </p>
    </div>

    <a href="{{ route('admin.users.create') }}"
       class="btn btn-primary">

        <i class="fas fa-plus me-2"></i>
        Tambah User

    </a>

</div>

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th width="180">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($users as $user)

                    <tr>

                        <td>
                            #{{ $user->id }}
                        </td>

                        <td>

                            <div class="fw-semibold">
                                {{ $user->name }}
                            </div>

                        </td>

                        <td>
                            {{ $user->email }}
                        </td>

                        <td>

                            @if($user->role == 'admin')

                                <span class="badge bg-danger">
                                    ADMIN
                                </span>

                            @elseif($user->role == 'manager')

                                <span class="badge bg-warning text-dark">
                                    MANAGER
                                </span>

                            @else

                                <span class="badge bg-primary">
                                    CREW
                                </span>

                            @endif

                        </td>

                        <td>

                            <span class="badge bg-success">
                                Aktif
                            </span>

                        </td>

                        <td>

                            <a href="{{ route('admin.users.edit',$user->id) }}"
                               class="btn btn-warning btn-sm">

                                <i class="fas fa-edit"></i>

                            </a>

                            <form action="{{ route('admin.users.delete',$user->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Hapus user ini?')"
                                    class="btn btn-danger btn-sm">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="text-center text-muted">

                            Tidak ada data user

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">

            {{ $users->links() }}

        </div>

    </div>

</div>

</div>

@endsection
