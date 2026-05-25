<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Rental PS - Data Playstation</title>



    <!-- Bootstrap 5 CSS -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons (Optional biar keren) -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



    <style>

        body {

            background-color: #121212; /* Darker background */

        }

        .card {

            border: none;

            border-radius: 15px;

        }

        .table {

            vertical-align: middle;

        }

        .btn {

            border-radius: 8px;

        }

    </style>

</head>



<body class="text-light">



<div class="container mt-5">



    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold text-uppercase tracking-wider">

                <i class="bi bi-controller text-primary"></i> Data Playstation

            </h2>

            <p class="text-secondary m-0">Kelola unit console rental kamu di sini.</p>

        </div>



        <div class="d-flex gap-2">

            <!-- TOMBOL BACK TO DASHBOARD -->

            <a href="/dashboard" class="btn btn-outline-light px-3">

                <i class="bi bi-house-door"></i> Back

            </a>



            <!-- TOMBOL TAMBAH -->

            <a href="/playstation/create" class="btn btn-success px-3">

                <i class="bi bi-plus-lg"></i> Tambah PS

            </a>

        </div>

    </div>



    {{-- ALERT SUCCESS --}}

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">

            <i class="bi bi-check-circle-fill me-2"></i>

            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

        </div>

    @endif



    {{-- ALERT ERROR --}}

    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">

            <i class="bi bi-exclamation-triangle-fill me-2"></i>

            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

        </div>

    @endif



    <div class="card bg-dark border border-secondary shadow-lg">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-dark table-hover m-0">

                    <thead class="table-secondary text-dark">

                        <tr>

                            <th class="py-3 ps-4">No</th>

                            <th class="py-3">Nama PS</th>

                            <th class="py-3">Tipe</th>

                            <th class="py-3">Status</th>

                            <th class="py-3 text-center" width="200">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($data as $ps)

                        <tr>

                            <td class="ps-4">{{ $loop->iteration }}</td>

                            <td class="fw-semibold">{{ $ps->nama_ps }}</td>

                            <td>

                                <span class="badge border border-light text-light fw-normal">

                                    {{ $ps->tipe }}

                                </span>

                            </td>

                            <td>

                                @if($ps->status == 'kosong')

                                    <span class="badge bg-success shadow-sm">

                                        <i class="bi bi-check-lg"></i> Tersedia

                                    </span>

                                @elseif($ps->status == 'dipakai')

                                    <span class="badge bg-danger shadow-sm">

                                        <i class="bi bi-person-fill"></i> Sedang Main

                                    </span>

                                @else

                                    <span class="badge bg-secondary">

                                        Nonaktif

                                    </span>

                                @endif

                            </td>

                            <td class="text-center">

                                <div class="btn-group" role="group">

                                    <a href="/playstation/{{ $ps->id }}/edit"

                                       class="btn btn-warning btn-sm px-3">

                                        <i class="bi bi-pencil-square"></i> Edit

                                    </a>



                                    <form action="/playstation/{{ $ps->id }}" method="POST" class="d-inline">

                                        @csrf

                                        @method('DELETE')

                                        <button type="submit"

                                                class="btn btn-danger btn-sm px-3"

                                                onclick="return confirm('Yakin ingin menghapus unit {{ $ps->nama_ps }}?')">

                                            <i class="bi bi-trash"></i> Hapus

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="5" class="text-center py-5 text-secondary">

                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>

                                Belum ada data Playstation.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>



    <p class="text-center text-secondary mt-4 small">

        &copy; {{ date('Y') }} Rental PS Management System

    </p>



</div>



<!-- Bootstrap Bundle JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



</body>

</html>

