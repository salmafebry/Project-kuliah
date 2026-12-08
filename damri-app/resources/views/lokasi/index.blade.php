@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold">Master Data Lokasi</h4>
            <a href="#" class="btn btn-success">+ Tambah</a>
        </div>

        <!-- Filter & Search -->
        <div class="row mb-3">
            <div class="col-md-4">
                <select class="form-select">
                    <option selected>Choose Filter by 'Area' & 'Status'</option>
                    <option value="Kota Bandung">Kota Bandung</option>
                    <option value="Kab. Bandung">Kab. Bandung</option>
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" class="form-control" placeholder="Search by 'Nama Jalan' or 'Titik Lokasi'">
            </div>
        </div>

        <!-- Tabel Lokasi -->
        <div class="card shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Area</th>
                            <th>Nama Jalan</th>
                            <th>Titik Lokasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Kota Bandung</td>
                            <td>Jl. Rancabolang</td>
                            <td>Pasar Rancabolang</td>
                            <td><span class="badge bg-success">Aktif</span></td>
                            <td class="text-center">
                                <a href="#" class="btn btn-sm btn-warning">Edit</a>
                                <a href="#" class="btn btn-sm btn-info">View</a>
                                <a href="#" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                        <tr>
                            <td>Kota Bandung</td>
                            <td>Jl. Soekarno Hatta</td>
                            <td>MIM Soekarno Hatta</td>
                            <td><span class="badge bg-success">Aktif</span></td>
                            <td class="text-center">
                                <a href="#" class="btn btn-sm btn-warning">Edit</a>
                                <a href="#" class="btn btn-sm btn-info">View</a>
                                <a href="#" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                        <tr>
                            <td>Kab. Bandung</td>
                            <td>Jl. Jakarta</td>
                            <td>Kejaksaan Negeri Kota Bandung</td>
                            <td><span class="badge bg-secondary">Tidak Aktif</span></td>
                            <td class="text-center">
                                <a href="#" class="btn btn-sm btn-warning">Edit</a>
                                <a href="#" class="btn btn-sm btn-info">View</a>
                                <a href="#" class="btn btn-sm btn-danger">Delete</a>

                            </td>
                        </tr>
                        <!-- Tambahkan baris lainnya sesuai data -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
