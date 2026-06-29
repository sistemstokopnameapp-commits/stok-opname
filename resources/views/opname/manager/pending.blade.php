<!DOCTYPE html>
<html>
<head>
    <title>Approval Stock Opname</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2>Approval Stock Opname</h2>

    <a href="{{ route('manager.dashboard') }}"
       class="btn btn-secondary mb-3">
        Kembali
    </a>

    @foreach($opnames as $opname)

        <div class="card mb-3">

            <div class="card-header">

                Opname #{{ $opname->id }}

                -

                {{ $opname->user->name ?? '-' }}

            </div>

            <div class="card-body">

                <table class="table">

                    <tr>
                        <th>Produk</th>
                        <th>Stok Sistem</th>
                        <th>Stok Fisik</th>
                        <th>Selisih</th>
                    </tr>

                    @foreach($opname->details as $detail)

                    <tr>

                        <td>
                            {{ $detail->product->name }}
                        </td>

                        <td>
                            {{ $detail->stok_sistem }}
                        </td>

                        <td>
                            {{ $detail->stok_fisik }}
                        </td>

                        <td>
                            {{ $detail->selisih }}
                        </td>

                    </tr>

                    @endforeach

                </table>

                <form action="{{ route('manager.approve',$opname->id) }}"
                      method="POST"
                      class="d-inline">

                    @csrf

                    <button class="btn btn-success">
                        Approve
                    </button>

                </form>

                <form action="{{ route('manager.reject',$opname->id) }}"
                      method="POST"
                      class="d-inline">

                    @csrf

                    <button class="btn btn-danger">
                        Reject
                    </button>

                </form>

            </div>

        </div>

    @endforeach

</div>

</body>
</html>