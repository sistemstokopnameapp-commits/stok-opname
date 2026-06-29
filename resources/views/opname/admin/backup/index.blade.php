@extends('layouts.app')

@section('content')

<div class="container-fluid">

```
<h2 class="fw-bold mb-4">

    Backup Database

</h2>

<div class="row">

    <div class="col-lg-6">

        <div class="card shadow border-0">

            <div class="card-body text-center">

                <i class="fas fa-database fa-4x text-primary mb-3"></i>

                <h4>

                    Backup Database

                </h4>

                <p class="text-muted">

                    Download seluruh database sistem stok opname.

                </p>

                <a href="{{ route('admin.backup.download') }}"
                   class="btn btn-primary">

                    <i class="fas fa-download me-2"></i>

                    Download Backup

                </a>

            </div>

        </div>

    </div>

    <div class="col-lg-6">

        <div class="card shadow border-0">

            <div class="card-body text-center">

                <i class="fas fa-history fa-4x text-success mb-3"></i>

                <h4>

                    Restore Database

                </h4>

                <p class="text-muted">

                    Upload file backup untuk mengembalikan data.

                </p>

                <form action="{{ route('admin.backup.restore') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <input type="file"
                           name="backup_file"
                           class="form-control mb-3">

                    <button class="btn btn-success">

                        Restore Backup

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>
```

</div>

@endsection
