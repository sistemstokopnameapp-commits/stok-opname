@extends('layouts.app')

@section('content')

<div class="container-fluid">

```
<h2 class="fw-bold mb-4">

    Audit Log

</h2>

<div class="card shadow border-0">

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

                <tr>

                    <th>User</th>
                    <th>Aktivitas</th>
                    <th>Deskripsi</th>
                    <th>Waktu</th>

                </tr>

            </thead>

            <tbody>

            @forelse($logs as $log)

                <tr>

                    <td>
                        {{ $log->user->name }}
                    </td>

                    <td>
                        {{ $log->activity }}
                    </td>

                    <td>
                        {{ $log->description }}
                    </td>

                    <td>
                        {{ $log->created_at }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="4"
                        class="text-center">

                        Belum ada aktivitas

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
