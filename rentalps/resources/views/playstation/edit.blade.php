<!DOCTYPE html>
<html>
<head>
    <title>Edit PS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-dark text-light">

<div class="container mt-5">

    <div class="card bg-secondary">

        <div class="card-body">

            <h2 class="mb-4">
                ✏ Edit Playstation
            </h2>

            <form
                action="/playstation/{{ $data->id }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label>Nama PS</label>

                    <input
                        type="text"
                        name="nama_ps"
                        value="{{ $data->nama_ps }}"
                        class="form-control">

                </div>

                <div class="mb-3">

                    <label>Tipe</label>

                    <input
                        type="text"
                        name="tipe"
                        value="{{ $data->tipe }}"
                        class="form-control">

                </div>

                <div class="mb-3">

                    <label>Status</label>

                    <select
                        name="status"
                        class="form-control">

                        <option value="kosong"
                            {{ $data->status == 'kosong' ? 'selected' : '' }}>

                            Kosong

                        </option>

                        <option value="dipakai"
                            {{ $data->status == 'dipakai' ? 'selected' : '' }}>

                            Dipakai

                        </option>

                        <option value="nonaktif"
                            {{ $data->status == 'nonaktif' ? 'selected' : '' }}>

                            Nonaktif

                        </option>

                    </select>

                </div>

                <button
                    type="submit"
                    class="btn btn-warning">

                    Update

                </button>

                <a href="/playstation"
                    class="btn btn-light">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>