<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Todo List</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <!-- Header -->
                <div class="text-center mb-4">
                    <h1 class="display-5 fw-bold text-primary">
                        <i class="bi bi-check2-square me-2"></i>Daftar Tugas
                    </h1>
                    <p class="text-muted">Kelola tugas harian Anda dengan mudah</p>
                </div>

                <!-- Card Container -->
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <!-- Form Input -->
                        <form method="POST" action="{{ route('tasks.store') }}" class="mb-4">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="name" class="form-control form-control"
                                    placeholder="Tambahkan tugas baru..." required autocomplete="off">
                                <button class="btn btn-primary" type="submit">
                                    <i class="bi bi-plus-circle me-1"></i>Tambah
                                </button>
                            </div>
                        </form>

                        <hr class="my-4">

                        <!-- Task List -->
                        @if (count($tasks) > 0)
                            <div class="list-group list-group-flush">
                                @foreach ($tasks as $task)
                                    <div
                                        class="list-group-item d-flex justify-content-between align-items-center px-0 border-0 border-bottom">
                                        <div class="d-flex align-items-center flex-grow-1">
                                            <i class="bi bi-circle text-muted me-3"></i>
                                            <span class="fs-5">{{ $task->name }}</span>
                                        </div>

                                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="ms-2"
                                            onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm"
                                                title="Hapus tugas">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Task Counter -->
                            <div class="mt-4 text-center">
                                <span class="badge bg-secondary fs-6">
                                    Total: {{ count($tasks) }} tugas
                                </span>
                            </div>
                        @else
                            <!-- Empty State -->
                            <div class="text-center py-5">
                                <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada tugas. Tambahkan tugas pertama Anda!</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Footer Info -->
                <div class="text-center mt-4">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Klik ikon tong sampah untuk menghapus tugas
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
